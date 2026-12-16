<?php
/**
 * Pages simples (mentions légales, déclaration d'accessibilité) : éditeur de blocs.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="contenu" tabindex="-1" class="section">
		<article class="conteneur conteneur--etroit">
			<h1><?php the_title(); ?></h1>
			<div class="texte-riche">
				<?php the_content(); ?>
			</div>
		</article>
	</main>
	<?php
endwhile;

get_footer();
