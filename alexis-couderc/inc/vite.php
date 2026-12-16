<?php
/**
 * Chargement des fichiers compilés par Vite.
 *
 * Vite écrit dist/.vite/manifest.json : il relie chaque fichier source
 * (src/js/main.js) au fichier compilé, dont le nom contient une empreinte
 * (main-3f2a1c.js). Le cache navigateur peut donc durer un an sans risque.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lit le manifeste Vite une seule fois par requête.
 *
 * @return array<string, array<string, mixed>>
 */
function couderc_vite_manifest(): array {
	static $manifest = null;

	if ( null === $manifest ) {
		$fichier  = COUDERC_THEME_DIR . '/dist/.vite/manifest.json';
		$manifest = is_readable( $fichier )
			? (array) json_decode( (string) file_get_contents( $fichier ), true ) // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local.
			: array();
	}

	return $manifest;
}

/**
 * Ajoute le JS d'une entrée Vite et ses CSS.
 *
 * @param string $entree Chemin source déclaré dans vite.config.js (ex. src/js/main.js).
 * @param string $nom    Identifiant WordPress du fichier.
 */
function couderc_vite_enqueue( string $entree, string $nom ): void {
	$manifest = couderc_vite_manifest();

	if ( empty( $manifest[ $entree ] ) ) {
		if ( current_user_can( 'manage_options' ) ) {
			trigger_error( 'Fichiers Vite absents : lancer « npm run build ».', E_USER_NOTICE ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_trigger_error
		}
		return;
	}

	$fichier = $manifest[ $entree ];

	foreach ( $fichier['css'] ?? array() as $index => $css ) {
		// Pas de numéro de version : le nom du fichier contient déjà une empreinte.
		wp_enqueue_style( "{$nom}-{$index}", COUDERC_THEME_URI . '/dist/' . $css, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	if ( str_ends_with( $fichier['file'], '.js' ) ) {
		wp_enqueue_script_module( $nom, COUDERC_THEME_URI . '/dist/' . $fichier['file'], array(), null );
	} else {
		wp_enqueue_style( $nom, COUDERC_THEME_URI . '/dist/' . $fichier['file'], array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}

add_action(
	'wp_enqueue_scripts',
	function () {
		couderc_vite_enqueue( 'src/js/main.js', 'ac-main' );
	}
);

/*
 * Le CSS du site est petit (quelques ko) : on le met directement dans la page
 * plutôt que de le charger à part. Une requête de moins, affichage plus rapide.
 */
add_filter(
	'style_loader_tag',
	function ( string $balise, string $nom, string $href ) {
		if ( ! str_starts_with( $nom, 'ac-main-' ) ) {
			return $balise;
		}

		// Attention : pas de url() relative dans le SCSS (les polices passent par theme.json).
		$relatif = substr( strtok( $href, '?' ), strlen( COUDERC_THEME_URI . '/dist/' ) );
		$chemin  = COUDERC_THEME_DIR . '/dist/' . $relatif;

		if ( str_contains( $relatif, '..' ) || ! is_readable( $chemin ) || filesize( $chemin ) > 20 * KB_IN_BYTES ) {
			return $balise;
		}

		return '<style id="' . esc_attr( $nom ) . '">' . file_get_contents( $chemin ) . '</style>' . "\n"; // phpcs:ignore
	},
	10,
	3
);
