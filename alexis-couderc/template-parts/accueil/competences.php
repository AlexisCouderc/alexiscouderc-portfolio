<?php
/**
 * Accueil – compétences groupées par catégorie (sans barres de niveau).
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

$categories = (array) couderc_accueil( 'competences' );
if ( ! array_filter( $categories ) ) {
	return;
}
?>
<section id="competences" class="section section--competences" aria-labelledby="competences-titre">
	<div class="conteneur">
		<h2 id="competences-titre" class="section__titre"><?php echo esc_html( (string) couderc_accueil( 'titre_competences' ) ); ?></h2>

		<div class="grille-competences">
			<?php foreach ( $categories as $categorie ) : ?>
				<div class="competence">
					<h3 class="competence__titre"><?php echo esc_html( $categorie['categorie'] ?? '' ); ?></h3>
					<ul class="etiquettes" role="list">
						<?php foreach ( couderc_lignes( $categorie['elements'] ?? '' ) as $element ) : ?>
							<li class="etiquette"><?php echo esc_html( $element ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
