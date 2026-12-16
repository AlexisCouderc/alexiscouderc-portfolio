# alexiscouderc.fr — thème WordPress sur mesure

Site vitrine d'Alexis Couderc, développeur WordPress full stack (PHP, WooCommerce) à Toulouse.
Le site est aussi une démonstration : thème écrit à la main, sans constructeur de pages,
rapide, accessible et sans cookie de suivi.

## Choix techniques

| Sujet | Choix | Pourquoi |
| --- | --- | --- |
| Thème | Hybride : gabarits PHP + `theme.json` | Contrôle total du HTML, réglages de l'éditeur centralisés |
| Contenus | [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/) | Tous les textes se modifient dans l'admin ; structure des champs versionnée en JSON |
| Réalisations | Type de contenu `realisation` + taxonomie `technologie` | Déclarés dans le code (`inc/realisations.php`) |
| Front | Vite + SCSS, JavaScript vanilla (< 1 ko) | Build rapide, fichiers avec empreinte (cache d'un an) |
| Polices | Questrial et Montserrat (latin) en WOFF2, servies par le site, venant de Fontsource | Pas d’appel à Google Fonts, déclarées dans `theme.json` |
| SEO | Sans extension : title, description, Open Graph, JSON-LD `Person` / `CreativeWork`, `/wp-sitemap.xml` | Une seule extension sur le site |
| Local | [WordPress Playground CLI](https://wordpress.github.io/wordpress-playground/developers/local-development/wp-playground-cli) | WordPress + PHP dans Node : ni Docker, ni PHP, ni MySQL à installer |
| Déploiement | GitHub Actions → rsync par SSH | `develop` → pré-production, `main` → production |

## Arborescence

```
alexis-couderc/            Le thème (seul dossier déployé)
  acf-json/                Groupes de champs SCF (synchronisés avec l'admin)
  assets/fonts|icons       Polices WOFF2, icônes SVG
  inc/                     Un fichier par rôle (setup, vite, scf, realisations, seo, security…)
  src/scss, src/js         Sources compilées par Vite dans dist/ (non versionné)
  template-parts/          Sections de l'accueil, carte d'une réalisation
  front-page.php …         Gabarits
config/setup/              Blueprint Playground et contenus de départ (local uniquement)
config/deploy/             .htaccess de production, exclusions rsync
.github/workflows/         Vérifications (PHPCS, build) et déploiement
```

## Installer en local

Prérequis : Node.js 22 ou plus.

```bash
npm install
npm run build      # compile les styles et scripts
npm run wp         # WordPress sur http://127.0.0.1:8888 (admin connecté automatiquement)
```

Dans un second terminal, pendant le développement :

```bash
npm run dev        # recompile à chaque enregistrement
```

Au premier lancement, le blueprint installe SCF, passe le site en français et crée les pages
et les réalisations de départ. Le site est conservé entre deux lancements ;
`npm run wp:reset` repart de zéro.

## Modifier le contenu

- **Textes de l'accueil** (nom, profil, compétences, parcours, contact, CV, photo) :
  Pages > Accueil.
- **Réalisations** : menu Réalisations. Ordre d'affichage : attribut « Ordre ».
  Le texte principal crée la page détail ; vide, la carte n'a pas de lien de détail.
  Pas de capture si le site a été refait depuis.
- **Référencement** : encadré « Référencement et partage » de chaque page.
- **Structure des champs** : modifier dans Champs (SCF) en local, commiter `acf-json/`,
  puis Champs > Synchronisation sur le serveur. Cette interface est masquée en production.

## Déployer

1. Sur le serveur (o2switch) : installer WordPress, l'extension Secure Custom Fields,
   et ajouter `config/deploy/.htaccess` au-dessus du bloc WordPress.
   Dans `wp-config.php` : `define( 'WP_ENVIRONMENT_TYPE', 'production' );` (ou `staging`).
2. Sur GitHub, créer les environnements `preproduction` et `production` avec les secrets
   `SSH_KEY`, `SSH_HOST`, `SSH_USER`, `SSH_KNOWN_HOSTS` et `THEME_PATH`
   (ex. `/home/compte/www/wp-content/themes/alexis-couderc`).
3. Créer la variable de dépôt `DEPLOIEMENT_ACTIF` = `true` (Settings > Secrets and variables > Actions).
4. Push sur `develop` : pré-production. Push sur `main` : production.

Aucun identifiant n'est dans le dépôt.

## Qualité

- `composer install && vendor/bin/phpcs` : normes WordPress (lancé aussi par GitHub Actions).
- `npm run lint` : mise en forme des sources.
- Accessibilité visée : RGAA 4.1 (lien d'évitement, focus visible, titres hiérarchisés,
  liens explicites, contrastes vérifiés, `prefers-reduced-motion`).
