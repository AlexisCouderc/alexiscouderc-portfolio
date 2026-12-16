<?php
/**
 * Page détail d'une réalisation : contexte, rôle, ce que j'ai fait, technologies.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$role    = (string) ac_champ( 'role' );
	$url     = (string) ac_champ( 'url' );
	$capture = (int) ac_champ( 'capture' );
	$mobile  = (int) ac_champ( 'capture_mobile' );
	?>
	<main id="contenu" tabindex="-1" class="section">
		<article class="conteneur conteneur--etroit realisation">
			<p class="fil-ariane">
				<a href="<?php echo esc_url( home_url( '/#realisations' ) ); ?>"><?php esc_html_e( '← Toutes les réalisations', 'alexis-couderc' ); ?></a>
			</p>

			<h1 class="realisation__titre"><?php the_title(); ?></h1>

			<dl class="realisation__fiche">
				<div><dt><?php esc_html_e( 'Année', 'alexis-couderc' ); ?></dt><dd><?php echo esc_html( (string) ac_champ( 'annee' ) ); ?><?php echo ac_champ( 'version' ) ? ' – ' . esc_html( (string) ac_champ( 'version' ) ) : ''; ?></dd></div>
				<div><dt><?php esc_html_e( 'Mon rôle', 'alexis-couderc' ); ?></dt><dd><?php echo esc_html( ac_roles()[ $role ] ?? '' ); ?></dd></div>
				<?php if ( ac_champ( 'entreprise' ) ) : ?>
					<div><dt><?php esc_html_e( 'Réalisé chez', 'alexis-couderc' ); ?></dt><dd><?php echo esc_html( (string) ac_champ( 'entreprise' ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( ac_technologies( get_the_ID() ) ) : ?>
					<div><dt><?php esc_html_e( 'Technologies', 'alexis-couderc' ); ?></dt><dd><?php echo esc_html( implode( ', ', ac_technologies( get_the_ID() ) ) ); ?></dd></div>
				<?php endif; ?>
			</dl>

			<?php if ( $capture || $mobile ) : ?>
				<div class="realisation__captures">
					<?php
					if ( $capture ) {
						echo wp_get_attachment_image( $capture, 'capture-grande', false, array( 'class' => 'realisation__capture', 'sizes' => '(min-width: 48rem) 44rem, 92vw' ) );
					}
					if ( $mobile ) {
						echo wp_get_attachment_image( $mobile, 'capture-mobile', false, array( 'class' => 'realisation__capture realisation__capture--mobile' ) );
					}
					?>
				</div>
			<?php endif; ?>

			<div class="texte-riche">
				<?php the_content(); ?>
			</div>

			<?php if ( $url && ac_champ( 'afficher_lien' ) ) : ?>
				<p><?php ac_lien_externe( $url, __( 'Voir le site', 'alexis-couderc' ), 'bouton', get_the_title() ); ?></p>
			<?php endif; ?>
		</article>
	</main>
	<?php
endwhile;

get_footer();
