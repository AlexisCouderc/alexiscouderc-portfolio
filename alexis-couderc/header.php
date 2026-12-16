<?php
/**
 * En-tête commun : <head>, lien d'évitement, barre de navigation.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

// Sur les autres pages, les ancres pointent vers l'accueil (/#realisations).
$ancre = is_front_page() ? '' : home_url( '/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="lien-evitement" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'alexis-couderc' ); ?></a>

<header class="entete-site">
	<div class="conteneur entete-site__inner">
		<a class="entete-site__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
			<?php echo esc_html( couderc_accueil( 'nom' ) ? couderc_accueil( 'nom' ) : get_bloginfo( 'name' ) ); ?>
		</a>

		<nav class="nav-principale" aria-label="<?php esc_attr_e( 'Menu principal', 'alexis-couderc' ); ?>">
			<?php
			if ( has_nav_menu( 'principal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'principal',
						'container'      => false,
						'menu_class'     => 'nav-principale__liste',
						'depth'          => 1,
					)
				);
			} else {
				// Menu par défaut si aucun menu n'est choisi dans Apparence > Menus.
				$liens = array(
					'realisations' => __( 'Réalisations', 'alexis-couderc' ),
					'competences'  => __( 'Compétences', 'alexis-couderc' ),
					'parcours'     => __( 'Parcours', 'alexis-couderc' ),
					'contact'      => __( 'Contact', 'alexis-couderc' ),
				);
				echo '<ul class="nav-principale__liste">';
				foreach ( $liens as $section => $libelle ) {
					printf( '<li><a href="%s#%s">%s</a></li>', esc_url( $ancre ), esc_attr( $section ), esc_html( $libelle ) );
				}
				echo '</ul>';
			}
			?>
		</nav>
	</div>
</header>
