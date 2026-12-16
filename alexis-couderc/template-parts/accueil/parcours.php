<?php
/**
 * Accueil – parcours professionnel (frise simple).
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$experiences = (array) couderc_accueil( 'parcours' );
if ( ! array_filter( $experiences ) ) {
	return;
}
?>
<section id="parcours" class="section section--parcours" aria-labelledby="parcours-titre">
	<div class="conteneur conteneur--etroit">
		<h2 id="parcours-titre" class="section__titre"><?php echo esc_html( (string) couderc_accueil( 'titre_parcours' ) ); ?></h2>

		<ol class="frise" role="list">
			<?php foreach ( $experiences as $experience ) : ?>
				<li class="frise__etape">
					<p class="frise__dates"><?php echo esc_html( $experience['dates'] ?? '' ); ?></p>
					<h3 class="frise__entreprise">
						<?php if ( ! empty( $experience['lien'] ) ) : ?>
							<?php couderc_lien_externe( $experience['lien'], $experience['entreprise'] ?? '' ); ?>
						<?php else : ?>
							<?php echo esc_html( $experience['entreprise'] ?? '' ); ?>
						<?php endif; ?>
					</h3>
					<?php if ( ! empty( $experience['poste'] ) ) : ?>
						<p class="frise__poste"><?php echo esc_html( $experience['poste'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $experience['description'] ) ) : ?>
						<p class="frise__description"><?php echo esc_html( $experience['description'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
