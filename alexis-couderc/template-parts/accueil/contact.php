<?php
/**
 * Accueil – contact : e-mail et LinkedIn (pas de téléphone public).
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$email    = couderc_email();
$linkedin = (string) couderc_accueil( 'linkedin' );
?>
<section id="contact" class="section section--contact" aria-labelledby="contact-titre">
	<div class="conteneur conteneur--etroit">
		<h2 id="contact-titre" class="section__titre"><?php echo esc_html( (string) couderc_accueil( 'titre_contact' ) ); ?></h2>

		<?php if ( couderc_accueil( 'texte_contact' ) ) : ?>
			<p class="section__intro"><?php echo esc_html( (string) couderc_accueil( 'texte_contact' ) ); ?></p>
		<?php endif; ?>

		<ul class="contact" role="list">
			<?php if ( $email ) : ?>
				<li>
					<a class="bouton" href="mailto:<?php echo $email; // phpcs:ignore -- déjà encodé par antispambot(). ?>">
						<?php couderc_icone( 'email' ); ?>
						<?php echo $email; // phpcs:ignore -- déjà encodé par antispambot(). ?>
					</a>
				</li>
			<?php endif; ?>
			<?php if ( $linkedin ) : ?>
				<li>
					<?php couderc_lien_externe( $linkedin, __( 'Mon profil LinkedIn', 'alexis-couderc' ), 'bouton bouton--contour' ); ?>
				</li>
			<?php endif; ?>
		</ul>
	</div>
</section>
