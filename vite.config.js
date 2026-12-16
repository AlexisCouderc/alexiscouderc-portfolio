// Compilation des styles et scripts du thème.
// npm run dev   : recompile à chaque enregistrement (WordPress tourne à part, sur wp-env).
// npm run build : version de production, minifiée, avec empreinte dans les noms de fichiers.
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

const chemin = (p) => fileURLToPath(new URL(p, import.meta.url));

export default defineConfig(({ mode }) => ({
  root: 'alexis-couderc',
  base: './',
  publicDir: false,
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true, // Lu par alexis-couderc/inc/vite.php.
    sourcemap: mode === 'development',
    cssCodeSplit: true,
    rolldownOptions: {
      input: {
        main: chemin('./alexis-couderc/src/js/main.js'),
        editor: chemin('./alexis-couderc/src/scss/editor.scss'),
      },
      output: {
        // editor.css garde un nom fixe : add_editor_style() ne lit pas le manifeste.
        assetFileNames: (info) =>
          info.names?.[0] === 'editor.css' ? 'editor.css' : 'assets/[name]-[hash][extname]',
      },
    },
  },
}));
