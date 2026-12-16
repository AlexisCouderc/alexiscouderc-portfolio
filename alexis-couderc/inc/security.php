<?php
/**
 * Sécurité côté thème.
 *
 * Les en-têtes sont aussi posés par le serveur (config/deploy/.htaccess) ;
 * les envoyer depuis PHP garantit qu'ils sont présents même en local.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'send_headers',
	function () {
		if ( is_admin() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
	}
);

// XML-RPC : inutile (pas d'appli mobile ni de pingbacks) et souvent attaqué.
add_filter( 'xmlrpc_enabled', '__return_false' );

// L'API REST ne liste pas les comptes utilisateurs aux visiteurs.
add_filter(
	'rest_endpoints',
	function ( array $routes ) {
		if ( ! is_user_logged_in() ) {
			unset( $routes['/wp/v2/users'], $routes['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $routes;
	}
);

// Message d'erreur de connexion neutre (ne dit pas si l'identifiant existe).
add_filter( 'login_errors', fn() => __( 'Identifiants incorrects.', 'alexis-couderc' ) );

// Pas d'énumération des auteurs par ?author=1.
add_action(
	'template_redirect',
	function () {
		if ( isset( $_GET['author'] ) && ! is_admin() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);
