<?php
/**
 * Gabarit de secours exigé par WordPress. Le site n'a pas d'articles :
 * il ne sert qu'en dernier recours.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="contenu" tabindex="-1" class="section">
	<div class="conteneur conteneur--etroit texte-riche">
		<?php
		while ( have_posts() ) :
			the_post();
			the_title( '<h1>', '</h1>' );
			the_content();
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
