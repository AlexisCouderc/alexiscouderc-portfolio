<?php
/**
 * Type de contenu « réalisation » et taxonomie « technologie ».
 *
 * Déclarés dans le code (et non dans l'interface SCF) pour être versionnés
 * et lisibles par un recruteur qui parcourt le dépôt.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'realisation',
			array(
				'labels'        => array(
					'name'               => __( 'Réalisations', 'alexis-couderc' ),
					'singular_name'      => __( 'Réalisation', 'alexis-couderc' ),
					'add_new'            => __( 'Ajouter', 'alexis-couderc' ),
					'add_new_item'       => __( 'Ajouter une réalisation', 'alexis-couderc' ),
					'edit_item'          => __( 'Modifier la réalisation', 'alexis-couderc' ),
					'view_item'          => __( 'Voir la réalisation', 'alexis-couderc' ),
					'all_items'          => __( 'Toutes les réalisations', 'alexis-couderc' ),
					'search_items'       => __( 'Rechercher', 'alexis-couderc' ),
					'not_found'          => __( 'Aucune réalisation.', 'alexis-couderc' ),
					'not_found_in_trash' => __( 'Aucune réalisation dans la corbeille.', 'alexis-couderc' ),
				),
				'public'        => true,
				'has_archive'   => false, // La liste est sur l'accueil (#realisations).
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 5,
				'show_in_rest'  => true, // Éditeur de blocs pour la page détail.
				'supports'      => array( 'title', 'editor', 'page-attributes', 'revisions' ),
				'rewrite'       => array(
					'slug'       => 'realisations',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			'technologie',
			'realisation',
			array(
				'labels'            => array(
					'name'          => __( 'Technologies', 'alexis-couderc' ),
					'singular_name' => __( 'Technologie', 'alexis-couderc' ),
					'add_new_item'  => __( 'Ajouter une technologie', 'alexis-couderc' ),
					'search_items'  => __( 'Rechercher', 'alexis-couderc' ),
				),
				'public'            => false, // Pas de page par technologie.
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => false,
			)
		);
	}
);

/**
 * Réalisations de la plus récente à la plus ancienne (champ « Année »).
 *
 * À année égale, l'attribut « Ordre » départage. Sans année, en fin de liste.
 *
 * @return WP_Post[]
 */
function couderc_realisations(): array {
	$realisations = get_posts(
		array(
			'post_type'      => 'realisation',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);

	// Tri en PHP : une requête sur le champ exclurait les réalisations sans année.
	usort(
		$realisations,
		function ( WP_Post $a, WP_Post $b ): int {
			$annee_a = (int) get_post_meta( $a->ID, 'annee', true );
			$annee_b = (int) get_post_meta( $b->ID, 'annee', true );
			if ( $annee_a !== $annee_b ) {
				return $annee_b <=> $annee_a;
			}
			return $a->menu_order <=> $b->menu_order;
		}
	);

	return $realisations;
}

/**
 * Libellés des rôles (mêmes valeurs que le champ « role » dans SCF).
 *
 * @return array<string, string>
 */
function couderc_roles(): array {
	return array(
		'complet'       => __( 'Développement complet', 'alexis-couderc' ),
		'front'         => __( 'Développement front-end', 'alexis-couderc' ),
		'accessibilite' => __( 'Accessibilité (RGAA)', 'alexis-couderc' ),
	);
}

// Colonnes utiles dans la liste de l'admin : année et rôle.
add_filter(
	'manage_realisation_posts_columns',
	function ( array $colonnes ) {
		$colonnes['annee'] = __( 'Année', 'alexis-couderc' );
		$colonnes['role']  = __( 'Rôle', 'alexis-couderc' );
		return $colonnes;
	}
);

add_action(
	'manage_realisation_posts_custom_column',
	function ( string $colonne, int $post_id ) {
		if ( 'annee' === $colonne ) {
			echo esc_html( (string) couderc_champ( 'annee', $post_id ) );
		}
		if ( 'role' === $colonne ) {
			echo esc_html( couderc_roles()[ couderc_champ( 'role', $post_id ) ] ?? '' );
		}
	},
	10,
	2
);
