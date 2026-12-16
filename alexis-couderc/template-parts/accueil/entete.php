<?php
/**
 * Accueil – en-tête : nom, métier, photo, boutons.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$photo = (int) couderc_accueil( 'photo' );
$cv    = (int) couderc_accueil( 'cv' );
?>
<section class="hero" aria-labelledby="hero-titre">
	<div class="conteneur hero__inner">
		<div class="hero__texte">
			<h1 id="hero-titre" class="hero__titre">
				<?php echo esc_html( (string) couderc_accueil( 'nom' ) ); ?>
				<span class="hero__metier"><?php echo esc_html( (string) couderc_accueil( 'metier' ) ); ?></span>
			</h1>

			<?php if ( couderc_accueil( 'accroche' ) ) : ?>
				<p class="hero__accroche"><?php echo esc_html( (string) couderc_accueil( 'accroche' ) ); ?></p>
			<?php endif; ?>

			<div class="hero__actions">
				<a class="bouton" href="#realisations"><?php esc_html_e( 'Voir mes réalisations', 'alexis-couderc' ); ?></a>

				<?php if ( $cv ) : ?>
					<?php
					// RGAA 6.1 : un lien de téléchargement indique le format et le poids du fichier.
					$poids = size_format( (int) filesize( (string) get_attached_file( $cv ) ) );
					?>
					<a class="bouton bouton--contour" href="<?php echo esc_url( (string) wp_get_attachment_url( $cv ) ); ?>" download>
						<?php couderc_icone( 'telecharger' ); ?>
						<?php esc_html_e( 'Télécharger mon CV', 'alexis-couderc' ); ?>
						<span class="bouton__info">(<?php echo esc_html( 'PDF, ' . $poids ); ?>)</span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $photo ) : ?>
			<div class="hero__photo">
				<?php
				// Image principale : chargée tout de suite (pas de lazy-load), priorité haute.
				echo wp_get_attachment_image(
					$photo,
					'medium_large',
					false,
					array(
						'class'         => 'hero__image',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 48rem) 20rem, 14rem',
						'alt'           => '', // Décorative : le nom est déjà dans le titre juste à côté.
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
