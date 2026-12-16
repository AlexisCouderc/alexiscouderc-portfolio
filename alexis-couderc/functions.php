<?php
/**
 * Point d'entrée du thème.
 *
 * Chaque fichier de inc/ a un seul rôle : on le lit sans avoir à parcourir tout le thème.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

define( 'AC_THEME_DIR', get_template_directory() );
define( 'AC_THEME_URI', get_template_directory_uri() );

require AC_THEME_DIR . '/inc/setup.php';        // Réglages du thème, nettoyage de WordPress.
require AC_THEME_DIR . '/inc/vite.php';         // Chargement des fichiers compilés par Vite.
require AC_THEME_DIR . '/inc/scf.php';          // Secure Custom Fields : page d'options, JSON local.
require AC_THEME_DIR . '/inc/realisations.php'; // Type de contenu « réalisation » et taxonomie.
require AC_THEME_DIR . '/inc/helpers.php';      // Petites fonctions utilisées dans les gabarits.
require AC_THEME_DIR . '/inc/seo.php';          // Title, meta description, Open Graph, JSON-LD.
require AC_THEME_DIR . '/inc/security.php';     // En-têtes de sécurité et durcissement.
