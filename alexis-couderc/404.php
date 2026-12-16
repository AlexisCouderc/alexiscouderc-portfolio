<?php
/**
 * Page introuvable.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="contenu" tabindex="-1" class="section">
	<div class="conteneur conteneur--etroit">
		<h1><?php esc_html_e( 'Page introuvable', 'alexis-couderc' ); ?></h1>
		<p><?php esc_html_e( 'Cette page n\'existe pas ou a été déplacée.', 'alexis-couderc' ); ?></p>
		<p><a class="bouton" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l\'accueil', 'alexis-couderc' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
