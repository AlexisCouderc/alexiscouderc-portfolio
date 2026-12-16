<?php
/**
 * Petites fonctions d'affichage partagées par les gabarits.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Affiche une icône SVG du dossier assets/icons/.
 *
 * Les icônes sont décoratives (aria-hidden) : le texte du lien ou du bouton
 * qui les accompagne porte le sens.
 *
 * @param string $nom Nom du fichier sans extension.
 */
function couderc_icone( string $nom ): void {
	$fichier = COUDERC_THEME_DIR . '/assets/icons/' . sanitize_file_name( $nom ) . '.svg';

	if ( is_readable( $fichier ) ) {
		echo str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" class="icone" ', (string) file_get_contents( $fichier ) ); // phpcs:ignore -- fichier SVG du thème.
	}
}

/**
 * Lien ouvert dans un nouvel onglet, avec l'information pour les lecteurs d'écran
 * (critère RGAA 6.1 : lien explicite).
 *
 * @param string $url   Adresse.
 * @param string $texte Texte visible du lien.
 * @param string $classes Classes CSS.
 * @param string $titre Contexte ajouté pour les lecteurs d'écran (ex. nom du site).
 */
function couderc_lien_externe( string $url, string $texte, string $classes = '', string $titre = '' ): void {
	printf(
		'<a href="%1$s" class="%2$s" target="_blank" rel="noopener">%3$s<span class="visually-hidden">%4$s (%5$s)</span></a>',
		esc_url( $url ),
		esc_attr( $classes ),
		esc_html( $texte ),
		$titre ? ' ' . esc_html( $titre ) : '',
		esc_html__( 'nouvelle fenêtre', 'alexis-couderc' )
	);
}

/**
 * Transforme un texte « une entrée par ligne » en liste.
 *
 * @param string|null $texte Texte saisi dans l'admin.
 * @return string[]
 */
function couderc_lignes( ?string $texte ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $texte ) ) ) );
}

/**
 * Technologies d'une réalisation.
 *
 * @param int $post_id Réalisation.
 * @return string[]
 */
function couderc_technologies( int $post_id ): array {
	$termes = get_the_terms( $post_id, 'technologie' );
	return is_array( $termes ) ? wp_list_pluck( $termes, 'name' ) : array();
}

/**
 * La réalisation a-t-elle une page détail ? Oui si son texte principal est rempli.
 *
 * @param WP_Post $post Réalisation.
 */
function couderc_a_une_page_detail( WP_Post $post ): bool {
	return '' !== trim( wp_strip_all_tags( $post->post_content ) );
}

/**
 * Adresse e-mail protégée contre les robots qui collectent les adresses.
 */
function couderc_email(): string {
	$email = (string) couderc_accueil( 'email' );
	return is_email( $email ) ? antispambot( $email ) : '';
}
