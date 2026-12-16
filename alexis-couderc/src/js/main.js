// Point d'entrée Vite : les styles, puis les petits comportements du site.
// Le site fonctionne sans JavaScript ; ce fichier ne fait qu'améliorer.
import '../scss/main.scss';

// Lien actif dans le menu selon la section visible (aria-current pour les lecteurs d'écran).
const liens = [...document.querySelectorAll('.nav-principale a[href*="#"]')];
const sections = liens
  .map((lien) => document.getElementById(new URL(lien.href).hash.slice(1)))
  .filter(Boolean);

if (sections.length && 'IntersectionObserver' in window) {
  const observateur = new IntersectionObserver(
    (entrees) => {
      for (const entree of entrees) {
        if (!entree.isIntersecting) continue;
        for (const lien of liens) {
          const actif = new URL(lien.href).hash === `#${entree.target.id}`;
          if (actif) lien.setAttribute('aria-current', 'location');
          else lien.removeAttribute('aria-current');
        }
      }
    },
    { rootMargin: '-45% 0px -50% 0px' },
  );
  sections.forEach((section) => observateur.observe(section));
}
