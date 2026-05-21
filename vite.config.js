import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        sidebar: 'assets/src/sidebar/index.jsx'
      },
      external: [
        '@wordpress/element',
        '@wordpress/components',
        '@wordpress/plugins',
        '@wordpress/edit-post',
        '@wordpress/data'
      ],
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: '[name]-[hash].js',
        assetFileNames: '[name]-[hash].[ext]',
        globals: {
          '@wordpress/element': 'wp.element',
          '@wordpress/components': 'wp.components',
          '@wordpress/plugins': 'wp.plugins',
          '@wordpress/edit-post': 'wp.editPost',
          '@wordpress/data': 'wp.data'
        }
      }
    }
  }
});
