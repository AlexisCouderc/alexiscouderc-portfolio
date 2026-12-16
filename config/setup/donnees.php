<?php
/**
 * Contenus de départ, pour ne pas partir d'une page vide en local.
 * Lancé par installer.sh avec « wp eval-file ». Peut être relancé : rien n'est créé en double.
 *
 * Ensuite, tout se modifie dans l'admin (page « Accueil », menu « Réalisations »).
 *
 * @package AlexisCouderc
 */

if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'Secure Custom Fields doit être actif.' );
}

/**
 * Crée une page si elle n'existe pas, renvoie son identifiant.
 */
function couderc_seed_page( string $titre, string $contenu = '' ): int {
	$page = get_page_by_path( sanitize_title( $titre ) );
	if ( $page ) {
		return $page->ID;
	}
	return (int) wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $titre,
			'post_content' => $contenu,
		)
	);
}

// --- Pages -------------------------------------------------------------------
$accueil = couderc_seed_page( 'Accueil' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $accueil );

$mentions = couderc_seed_page(
	'Mentions légales',
	"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Éditeur du site</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>Alexis Couderc, Toulouse. Contact : voir la section Contact de l’accueil.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Hébergement</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>À compléter : nom, adresse et téléphone de l’hébergeur.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Données personnelles et cookies</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>Ce site ne dépose aucun cookie de suivi et ne collecte aucune donnée personnelle.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Réalisations présentées</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>Les sites présentés appartiennent à leurs propriétaires. Ils ont été réalisés au sein des agences et entreprises indiquées sur chaque fiche ; mon rôle y est précisé.</p>\n<!-- /wp:paragraph -->"
);

$accessibilite = couderc_seed_page(
	'Déclaration d’accessibilité',
	"<!-- wp:paragraph -->\n<p>Alexis Couderc s’engage à rendre ce site accessible, conformément au Référentiel général d’amélioration de l’accessibilité (RGAA 4.1).</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">État de conformité</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>À compléter après l’audit : « partiellement conforme » tant qu’un audit complet n’a pas été mené.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Vérifications réalisées</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>À compléter : contrastes, navigation au clavier, lecteur d’écran (NVDA + Firefox), Lighthouse, date des tests.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Retour d’information</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>Si vous rencontrez un problème d’accès, écrivez-moi (adresse dans la section Contact de l’accueil).</p>\n<!-- /wp:paragraph -->"
);

// Menu du pied de page : mentions et accessibilité.
if ( ! wp_get_nav_menu_object( 'Pied de page' ) ) {
	$menu = wp_create_nav_menu( 'Pied de page' );
	foreach ( array( $mentions, $accessibilite ) as $page_id ) {
		wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-object-id' => $page_id,
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
	set_theme_mod( 'nav_menu_locations', array( 'pied' => $menu ) );
}

// --- Textes de l'accueil (à reprendre depuis le CV) ---------------------------
$textes = array(
	'nom'                => 'Alexis Couderc',
	'metier'             => 'Développeur WordPress full stack',
	'accroche'           => 'PHP, WooCommerce · 6 ans d’expérience · Toulouse',
	'titre_profil'       => 'Profil',
	'profil'             => '<p>À remplacer par le profil du CV (trois phrases).</p>',
	'titre_realisations' => 'Réalisations',
	'intro_realisations' => 'Des sites en ligne, avec mon rôle exact sur chacun.',
	'titre_competences'  => 'Compétences',
	'titre_parcours'     => 'Parcours',
	'titre_contact'      => 'Contact',
	'texte_contact'      => 'Un poste, une mission, une question ? Écrivez-moi.',
	'loisir'             => 'Hors écran : modélisme.',
);
foreach ( $textes as $champ => $valeur ) {
	if ( ! get_field( $champ, $accueil ) ) {
		update_field( $champ, $valeur, $accueil );
	}
}

if ( ! get_field( 'competences', $accueil ) ) {
	update_field(
		'competences',
		array(
			array(
				'categorie' => 'À compléter (liste du CV)',
				'elements'  => "WordPress\nPHP\nWooCommerce",
			),
		),
		$accueil
	);
}

if ( ! get_field( 'parcours', $accueil ) ) {
	update_field(
		'parcours',
		array_map(
			fn( $entreprise ) => array(
				'entreprise'  => $entreprise,
				'poste'       => '',
				'dates'       => 'À compléter',
				'lien'        => '',
				'description' => '',
			),
			array( 'L’Atelier du Print', 'Objectif Papillon', 'Prisma Media', 'Earthlearning' )
		),
		$accueil
	);
}

// --- Réalisations du brief ---------------------------------------------------
// [titre, url, rôle, version, technologies]. Années à compléter dans l'admin.
$realisations = array(
	array( 'Géofoncier', 'https://geofoncier.fr', 'complet', 'Version de 2022, refaite depuis', 'WordPress, PHP' ),
	array( 'Mission Locale de Toulouse', 'https://mltoulouse.org', 'complet', '', 'WordPress, PHP' ),
	array( 'Capitole Finance-Tofinso', '', 'complet', '', 'WordPress, PHP' ),
	array( 'Bativigie', 'https://bativigie.fr', 'complet', '', 'WordPress, PHP' ),
	array( 'Sogefi', 'https://sogefi-sig.com', 'complet', '', 'WordPress, PHP' ),
	array( 'Gestion de Patrimoine', 'https://gestiondepatrimoine.com', 'complet', 'Refait depuis', 'WordPress, PHP' ),
	array( 'Bonjour Patrimoine', 'https://bonjourpatrimoine.fr', 'complet', 'Refait depuis', 'WordPress, PHP' ),
	array( 'MDPH de la Haute-Garonne', 'https://mdph31.fr', 'accessibilite', '', 'WordPress, RGAA' ),
	array( 'Groupe Mounès', '', 'front', '', 'Drupal' ),
	array( 'Pierre Passion', '', 'front', '', 'Drupal' ),
	array( 'Oppidea-Europolia', '', 'front', '', 'Drupal' ),
	array( 'Corsica Aventure', '', 'front', '', 'Drupal, multilingue (4 langues)' ),
	array( 'Odyssud', '', 'front', 'Saisons 2023 et 2024', 'Drupal' ),
	array( 'Fonroche', '', 'front', '', 'Drupal' ),
	array( 'Benefactor', '', 'front', '', 'Drupal' ),
	array( 'Zelidom', '', 'front', '', 'Drupal' ),
	array( 'Forsk', '', 'front', '', 'Drupal' ),
	array( 'Tourisme Corrèze', '', 'front', '', 'Drupal' ),
);

foreach ( $realisations as $ordre => list( $titre, $url, $role, $version, $technos ) ) {
	if ( get_page_by_path( sanitize_title( $titre ), OBJECT, 'realisation' ) ) {
		continue;
	}
	$id = (int) wp_insert_post(
		array(
			'post_type'   => 'realisation',
			'post_status' => 'publish',
			'post_title'  => $titre,
			'menu_order'  => $ordre,
		)
	);
	wp_set_object_terms( $id, array_map( 'trim', explode( ',', $technos ) ), 'technologie' );
	update_field( 'client', $titre, $id );
	update_field( 'role', $role, $id );
	update_field( 'entreprise', 'Objectif Papillon', $id );
	update_field( 'version', $version, $id );
	update_field( 'url', $url, $id );
	update_field( 'afficher_lien', $url ? 1 : 0, $id );
}

WP_CLI::success( 'Contenus de départ en place. Années, captures et textes : à compléter dans l’admin.' );
