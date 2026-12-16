<?php
/**
 * Secure Custom Fields (SCF, extension WordPress.org reprise d'ACF).
 *
 * Les groupes de champs sont enregistrés en JSON dans acf-json/ :
 * - modifier un groupe dans l'admin réécrit le fichier JSON (à commiter) ;
 * - sur un autre environnement, « Champs > Synchronisation » le réimporte.
 * Ainsi la structure des champs est versionnée avec le code.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'acf/settings/save_json',
	fn() => COUDERC_THEME_DIR . '/acf-json'
);

add_filter(
	'acf/settings/load_json',
	function ( array $chemins ) {
		$chemins[] = COUDERC_THEME_DIR . '/acf-json';
		return $chemins;
	}
);

/*
 * En production, l'interface de gestion des champs est masquée :
 * on modifie la structure en local, puis on déploie le JSON.
 */
add_filter(
	'acf/settings/show_admin',
	fn() => 'production' !== wp_get_environment_type()
);

/**
 * Lit un champ SCF sans casser le site si l'extension est désactivée.
 *
 * @param string   $nom     Nom du champ.
 * @param int|bool $post_id Contenu ciblé (par défaut le contenu courant).
 * @return mixed
 */
function couderc_champ( string $nom, $post_id = false ) {
	return function_exists( 'get_field' ) ? get_field( $nom, $post_id ) : null;
}

/**
 * Lit un champ de la page d'accueil (où sont réunis les contenus du site).
 *
 * @param string $nom Nom du champ.
 * @return mixed
 */
function couderc_accueil( string $nom ) {
	return couderc_champ( $nom, (int) get_option( 'page_on_front' ) );
}

// Message dans l'admin si SCF n'est pas activé.
add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'get_field' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p>';
			esc_html_e( 'Le thème a besoin de l\'extension « Secure Custom Fields ». Merci de l\'activer.', 'alexis-couderc' );
			echo '</p></div>';
		}
	}
);

/*
 * La page d'accueil n'a que des champs SCF : l'éditeur classique les affiche
 * en pleine page, au lieu du tiroir « Boîtes méta » de l'éditeur de blocs.
 */
add_filter(
	'use_block_editor_for_post',
	function ( bool $utiliser, WP_Post $post ) {
		return (int) get_option( 'page_on_front' ) === $post->ID ? false : $utiliser;
	},
	10,
	2
);
