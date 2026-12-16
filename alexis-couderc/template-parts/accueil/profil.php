<?php
/**
 * Accueil – profil en quelques phrases.
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$profil = (string) couderc_accueil( 'profil' );
if ( ! $profil ) {
	return;
}
?>
<section id="profil" class="section section--profil" aria-labelledby="profil-titre">
	<div class="conteneur conteneur--etroit">
		<h2 id="profil-titre" class="section__titre"><?php echo esc_html( (string) couderc_accueil( 'titre_profil' ) ); ?></h2>
		<div class="texte-riche"><?php echo wp_kses_post( $profil ); ?></div>
	</div>
</section>
