<?php
/**
 * Référencement sans extension : title, meta description, Open Graph (partage
 * LinkedIn), données structurées JSON-LD et plan du site.
 *
 * Le plan du site est celui de WordPress : /wp-sitemap.xml.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Titre SEO de la page courante (champ « Titre pour Google » s'il est rempli).
 */
function couderc_seo_titre(): string {
	$titre = is_singular() ? (string) couderc_champ( 'seo_titre' ) : '';
	return $titre ? $titre : wp_get_document_title();
}

/**
 * Description de la page courante.
 */
function couderc_seo_description(): string {
	if ( ! is_singular() ) {
		return get_bloginfo( 'description' );
	}

	$description = (string) couderc_champ( 'seo_description' );

	if ( ! $description && is_singular( 'realisation' ) ) {
		$description = (string) couderc_champ( 'resume' );
	}
	if ( ! $description ) {
		$description = get_bloginfo( 'description' );
	}

	return wp_html_excerpt( $description, 170, '…' );
}

/**
 * Image de partage : champ de la page, sinon capture de la réalisation, sinon photo.
 */
function couderc_seo_image(): string {
	$id = is_singular() ? (int) couderc_champ( 'seo_image' ) : 0;

	if ( ! $id && is_singular( 'realisation' ) ) {
		$id = (int) couderc_champ( 'capture' );
	}
	if ( ! $id ) {
		$id = (int) couderc_accueil( 'photo' );
	}

	return $id ? (string) wp_get_attachment_image_url( $id, 'large' ) : '';
}

// Le champ « Titre pour Google » remplace la balise <title>.
add_filter(
	'pre_get_document_title',
	function ( string $titre ) {
		$personnalise = is_singular() ? (string) couderc_champ( 'seo_titre' ) : '';
		return $personnalise ? $personnalise : $titre;
	}
);

// Séparateur du titre : « Page – Alexis Couderc ».
add_filter( 'document_title_separator', fn() => '–' );

add_action(
	'wp_head',
	function () {
		$titre       = couderc_seo_titre();
		$description = couderc_seo_description();
		$image       = couderc_seo_image();
		$url         = is_singular() ? (string) get_permalink() : home_url( '/' );

		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:type" content="%s">' . "\n", is_front_page() ? 'profile' : 'website' );
		printf( '<meta property="og:locale" content="fr_FR">' . "\n" );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $titre ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		if ( $image ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="theme-color" content="#2d3b4d">' . "\n";
	},
	1
);

/*
 * Données structurées (schema.org) : Person sur l'accueil,
 * CreativeWork sur la page d'une réalisation.
 */
add_action(
	'wp_head',
	function () {
		$personne = array(
			'@type'    => 'Person',
			'@id'      => home_url( '/#personne' ),
			'name'     => (string) couderc_accueil( 'nom' ),
			'jobTitle' => (string) couderc_accueil( 'metier' ),
			'url'      => home_url( '/' ),
			'address'  => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Toulouse',
				'addressCountry'  => 'FR',
			),
			'sameAs'   => array_values( array_filter( array( (string) couderc_accueil( 'linkedin' ) ) ) ),
		);

		$photo = (int) couderc_accueil( 'photo' );
		if ( $photo ) {
			$personne['image'] = wp_get_attachment_image_url( $photo, 'medium_large' );
		}

		if ( is_front_page() ) {
			$donnees = $personne;
		} elseif ( is_singular( 'realisation' ) ) {
			$donnees = array(
				'@type'       => 'CreativeWork',
				'name'        => get_the_title(),
				'url'         => (string) couderc_champ( 'url' ),
				'dateCreated' => (string) couderc_champ( 'annee' ),
				'keywords'    => implode( ', ', couderc_technologies( get_the_ID() ) ),
				'creator'     => array( '@id' => home_url( '/#personne' ) ),
				'description' => couderc_seo_description(),
			);
		} else {
			return;
		}

		$donnees = array( '@context' => 'https://schema.org' ) + array_filter( $donnees );

		echo '<script type="application/ld+json">' . wp_json_encode( $donnees, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
);

// Plan du site : pas de pages auteurs ni de taxonomies (elles n'ont pas de page publique).
add_filter(
	'wp_sitemaps_add_provider',
	fn( $fournisseur, string $nom ) => in_array( $nom, array( 'users', 'taxonomies' ), true ) ? false : $fournisseur,
	10,
	2
);

// Pages d'archives inutiles (auteur, date, recherche) : redirigées vers l'accueil.
add_action(
	'template_redirect',
	function () {
		if ( is_author() || is_date() || is_search() || is_attachment() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);
