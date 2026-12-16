<?php
/**
 * Pied de page commun.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$loisir = (string) couderc_accueil( 'loisir' );
?>
<footer class="pied-site">
	<div class="conteneur pied-site__inner">
		<p class="pied-site__copyright">
			© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ( couderc_accueil( 'nom' ) ? couderc_accueil( 'nom' ) : get_bloginfo( 'name' ) ) ); ?>
			<?php if ( $loisir ) : ?>
				<span class="pied-site__loisir"><?php couderc_icone( 'maquette' ); ?><?php echo esc_html( $loisir ); ?></span>
			<?php endif; ?>
		</p>

		<?php if ( has_nav_menu( 'pied' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Liens du pied de page', 'alexis-couderc' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'pied',
						'container'      => false,
						'menu_class'     => 'pied-site__liens',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
