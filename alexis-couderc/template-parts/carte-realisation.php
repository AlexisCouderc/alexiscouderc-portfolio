<?php
/**
 * Carte d'une réalisation (grille de l'accueil).
 *
 * Si le site a été refait et ne montre plus mon travail, on ne met pas de
 * capture : la carte affiche seulement le nom, l'année et le rôle.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

// Réalisation transmise par get_template_part(). Noms de variables choisis pour ne
// pas écraser les variables globales de WordPress ($post, $id…).
$realisation    = $args['post'];
$realisation_id = $realisation->ID;
$capture        = (int) couderc_champ( 'capture', $realisation_id );
$role_cle       = (string) couderc_champ( 'role', $realisation_id );
$url            = (string) couderc_champ( 'url', $realisation_id );
$detail         = couderc_a_une_page_detail( $realisation );
$titre          = get_the_title( $realisation );
?>
<li class="carte<?php echo $capture ? '' : ' carte--sans-capture'; ?>">
	<article class="carte__inner" aria-labelledby="carte-<?php echo (int) $realisation_id; ?>">
		<?php if ( $capture ) : ?>
			<div class="carte__capture">
				<?php
				echo wp_get_attachment_image(
					$capture,
					'capture-carte',
					false,
					array(
						'alt'   => '', // Décorative : le nom du site suit dans le titre.
						'sizes' => '(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 92vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="carte__corps">
			<p class="carte__meta">
				<?php if ( couderc_champ( 'annee', $realisation_id ) ) : ?>
					<span><?php echo esc_html( (string) couderc_champ( 'annee', $realisation_id ) ); ?></span>
				<?php endif; ?>
				<?php if ( couderc_champ( 'version', $realisation_id ) ) : ?>
					<span><?php echo esc_html( (string) couderc_champ( 'version', $realisation_id ) ); ?></span>
				<?php endif; ?>
			</p>

			<h3 class="carte__titre" id="carte-<?php echo (int) $realisation_id; ?>">
				<?php if ( $detail ) : ?>
					<a href="<?php echo esc_url( get_permalink( $realisation ) ); ?>"><?php echo esc_html( $titre ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $titre ); ?>
				<?php endif; ?>
			</h3>

			<p class="carte__role role role--<?php echo esc_attr( $role_cle ); ?>">
				<?php echo esc_html( couderc_roles()[ $role_cle ] ?? '' ); ?>
			</p>

			<?php if ( couderc_champ( 'resume', $realisation_id ) ) : ?>
				<p class="carte__resume"><?php echo esc_html( (string) couderc_champ( 'resume', $realisation_id ) ); ?></p>
			<?php endif; ?>

			<?php $technologies = couderc_technologies( $realisation_id ); ?>
			<?php if ( $technologies ) : ?>
				<ul class="etiquettes etiquettes--petites" role="list" aria-label="<?php esc_attr_e( 'Technologies', 'alexis-couderc' ); ?>">
					<?php foreach ( $technologies as $technologie ) : ?>
						<li class="etiquette"><?php echo esc_html( $technologie ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( couderc_champ( 'entreprise', $realisation_id ) ) : ?>
				<p class="carte__entreprise">
					<?php
					/* translators: %s : nom de l'agence ou de l'entreprise. */
					printf( esc_html__( 'Réalisé chez %s', 'alexis-couderc' ), esc_html( (string) couderc_champ( 'entreprise', $realisation_id ) ) );
					?>
				</p>
			<?php endif; ?>

			<?php if ( $url && couderc_champ( 'afficher_lien', $realisation_id ) ) : ?>
				<p class="carte__lien">
					<?php couderc_lien_externe( $url, __( 'Voir le site', 'alexis-couderc' ), 'lien-fleche', $titre ); ?>
				</p>
			<?php endif; ?>
		</div>
	</article>
</li>
