import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  build: {
    // Generar archivos en dist/
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'src/js/main.js'),
        style: resolve(__dirname, 'src/css/main.css'),
      },
      output: {
        entryFileNames: 'js/[name].js',
        chunkFileNames: 'js/[name].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name.endsWith('.css')) {
            return 'css/[name].[ext]';
          }
          return 'assets/[name].[ext]';
        },
      },
    },
  },
  server: {
    // Puerto para desarrollo
    port: 3000,
    strictPort: false,
    // Hot Module Replacement
    hmr: {
      host: 'localhost',
    },
  },
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: `@import "./src/css/_variables.scss";`,
      },
    },
  },
});
