<?php
/**
 * Page d'accueil : une seule page longue, découpée en sections avec ancres.
 * Chaque section est un fichier de template-parts/accueil/.
 *
 * Tous les textes viennent des champs SCF de la page « Accueil ».
 *
 * @package AlexisCouderc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="contenu" tabindex="-1">
	<?php
	get_template_part( 'template-parts/accueil/entete' );
	get_template_part( 'template-parts/accueil/profil' );
	get_template_part( 'template-parts/accueil/realisations' );
	get_template_part( 'template-parts/accueil/competences' );
	get_template_part( 'template-parts/accueil/parcours' );
	get_template_part( 'template-parts/accueil/contact' );
	?>
</main>
<?php
get_footer();
