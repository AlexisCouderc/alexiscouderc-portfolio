<?php
/**
 * Réglages du thème et nettoyage de ce que WordPress ajoute par défaut.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'html5',
			array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);

		// Styles du site appliqués aussi dans l'éditeur (pages légales).
		add_editor_style( 'dist/editor.css' );

		register_nav_menus(
			array(
				'principal' => __( 'Menu principal', 'alexis-couderc' ),
				'pied'      => __( 'Menu du pied de page', 'alexis-couderc' ),
			)
		);

		// Captures des réalisations : format 16/10, version mobile en portrait.
		add_image_size( 'capture-carte', 800, 500, true );
		add_image_size( 'capture-grande', 1600, 1000, true );
		add_image_size( 'capture-mobile', 390, 780, true );
	}
);

/*
 * Nettoyage de <head> : rien de ce qui suit n'est utile sur un site vitrine
 * et chaque ligne retirée allège la page.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );

// Le site n'a pas d'articles : on coupe les commentaires partout.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
		remove_menu_page( 'edit.php' ); // Articles : inutiles ici.
	}
);

// Styles de blocs chargés seulement pour les blocs présents dans la page.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

// La page d'accueil n'utilise pas de blocs : on retire leurs styles globaux.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);
