<?php
/**
 * Accueil – en-tête dessiné comme la boîte d'un kit de maquette :
 * tranche bleue avec le grade, face avec le nom, côté avec la photo et la fiche.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$photo   = (int) couderc_accueil( 'photo' );
$cv      = (int) couderc_accueil( 'cv' );
$grade   = (string) couderc_accueil( 'grade' );
$bandeau = array_values( array_filter( array_map( 'trim', explode( '·', (string) couderc_accueil( 'bandeau' ) ) ) ) );
$fiche   = array_filter( (array) couderc_accueil( 'fiche' ) );
$modele  = $bandeau ? end( $bandeau ) : '';
?>
<section class="boite" aria-labelledby="hero-titre">
	<div class="conteneur boite__cadre">
		<div class="boite__tranche" aria-hidden="true">
			<?php if ( $grade ) : ?>
				<span class="boite__grade"><?php echo esc_html( $grade ); ?></span>
			<?php endif; ?>
			<?php if ( $modele ) : ?>
				<span class="boite__tranche-texte"><?php echo esc_html( $modele ); ?></span>
			<?php endif; ?>
		</div>

		<div class="boite__face">
			<?php if ( $bandeau ) : ?>
				<ul class="boite__bandeau" role="list">
					<?php foreach ( $bandeau as $morceau ) : ?>
						<li><?php echo esc_html( $morceau ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<h1 id="hero-titre" class="boite__titre">
				<?php echo esc_html( (string) couderc_accueil( 'nom' ) ); ?>
				<span class="boite__metier"><?php echo esc_html( (string) couderc_accueil( 'metier' ) ); ?></span>
			</h1>

			<?php if ( couderc_accueil( 'accroche' ) ) : ?>
				<p class="boite__accroche"><?php echo esc_html( (string) couderc_accueil( 'accroche' ) ); ?></p>
			<?php endif; ?>

			<div class="boite__actions">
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

			<span class="boite__plaques" aria-hidden="true"><i></i><i></i><i></i></span>
		</div>

		<?php if ( $photo || $fiche ) : ?>
			<div class="boite__cote">
				<?php if ( $photo ) : ?>
					<div class="boite__photo">
						<?php
						// Image principale : chargée tout de suite (pas de lazy-load), priorité haute.
						echo wp_get_attachment_image(
							$photo,
							'medium_large',
							false,
							array(
								'class'         => 'boite__image',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'sizes'         => '(min-width: 64rem) 22rem, 100vw',
								'alt'           => '', // Décorative : le nom est déjà dans le titre juste à côté.
							)
						);
						?>
					</div>
				<?php endif; ?>

				<?php if ( $fiche ) : ?>
					<dl class="boite__fiche">
						<?php foreach ( $fiche as $ligne ) : ?>
							<div>
								<dt><?php echo esc_html( $ligne['libelle'] ?? '' ); ?></dt>
								<dd><?php echo esc_html( $ligne['valeur'] ?? '' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
