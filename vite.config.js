
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  root: './frontend',

  plugins: [react()],

  build: {
    outDir: '../dist',
    emptyOutDir: true,
  },

  server: {
    host: 'localhost',
    port: 5173,

    proxy: {
      '/api': {
        target: 'http://reileo.local',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/api/, '/backend/api'),
      },

      '/images': {
        target: 'http://reileo.local',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/images/, '/backend/images'),
      },

      '/backend/images': {
        target: 'http://reileo.local',
        changeOrigin: true,
      },
    },
  },
})
