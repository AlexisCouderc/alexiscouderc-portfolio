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

/** @var WP_Post $realisation */
$realisation = $args['post']; // Pas « $post » : ce nom est une variable globale de WordPress.
$id      = $realisation->ID;
$capture = (int) ac_champ( 'capture', $id );
$role    = (string) ac_champ( 'role', $id );
$url     = (string) ac_champ( 'url', $id );
$detail  = ac_a_une_page_detail( $realisation );
$titre   = get_the_title( $realisation );
?>
<li class="carte<?php echo $capture ? '' : ' carte--sans-capture'; ?>">
	<article class="carte__inner" aria-labelledby="carte-<?php echo (int) $id; ?>">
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
				<?php if ( ac_champ( 'annee', $id ) ) : ?>
					<span><?php echo esc_html( (string) ac_champ( 'annee', $id ) ); ?></span>
				<?php endif; ?>
				<?php if ( ac_champ( 'version', $id ) ) : ?>
					<span><?php echo esc_html( (string) ac_champ( 'version', $id ) ); ?></span>
				<?php endif; ?>
			</p>

			<h3 class="carte__titre" id="carte-<?php echo (int) $id; ?>">
				<?php if ( $detail ) : ?>
					<a href="<?php echo esc_url( get_permalink( $realisation ) ); ?>"><?php echo esc_html( $titre ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $titre ); ?>
				<?php endif; ?>
			</h3>

			<p class="carte__role role role--<?php echo esc_attr( $role ); ?>">
				<?php echo esc_html( ac_roles()[ $role ] ?? '' ); ?>
			</p>

			<?php if ( ac_champ( 'resume', $id ) ) : ?>
				<p class="carte__resume"><?php echo esc_html( (string) ac_champ( 'resume', $id ) ); ?></p>
			<?php endif; ?>

			<?php $technologies = ac_technologies( $id ); ?>
			<?php if ( $technologies ) : ?>
				<ul class="etiquettes etiquettes--petites" role="list" aria-label="<?php esc_attr_e( 'Technologies', 'alexis-couderc' ); ?>">
					<?php foreach ( $technologies as $technologie ) : ?>
						<li class="etiquette"><?php echo esc_html( $technologie ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( ac_champ( 'entreprise', $id ) ) : ?>
				<p class="carte__entreprise">
					<?php
					/* translators: %s : nom de l'agence ou de l'entreprise. */
					printf( esc_html__( 'Réalisé chez %s', 'alexis-couderc' ), esc_html( (string) ac_champ( 'entreprise', $id ) ) );
					?>
				</p>
			<?php endif; ?>

			<?php if ( $url && ac_champ( 'afficher_lien', $id ) ) : ?>
				<p class="carte__lien">
					<?php ac_lien_externe( $url, __( 'Voir le site', 'alexis-couderc' ), 'lien-fleche', $titre ); ?>
				</p>
			<?php endif; ?>
		</div>
	</article>
</li>
