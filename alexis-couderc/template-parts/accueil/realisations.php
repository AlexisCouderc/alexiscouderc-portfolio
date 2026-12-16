<?php
/**
 * Accueil – grille des réalisations.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$realisations = couderc_realisations();
?>
<section id="realisations" class="section section--realisations" aria-labelledby="realisations-titre">
	<div class="conteneur">
		<h2 id="realisations-titre" class="section__titre"><?php echo esc_html( (string) couderc_accueil( 'titre_realisations' ) ); ?></h2>

		<?php if ( couderc_accueil( 'intro_realisations' ) ) : ?>
			<p class="section__intro"><?php echo esc_html( (string) couderc_accueil( 'intro_realisations' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $realisations ) : ?>
			<ul class="grille-realisations" role="list">
				<?php
				foreach ( $realisations as $realisation ) {
					get_template_part( 'template-parts/carte-realisation', null, array( 'post' => $realisation ) );
				}
				?>
			</ul>
		<?php endif; ?>
	</div>
</section>
