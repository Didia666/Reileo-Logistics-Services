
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
<<<<<<< HEAD
    host: 'localhost',
=======
    allowedHosts: [
      'reileo-logistics-services-production.up.railway.app',
      process.env.RAILWAY_PUBLIC_DOMAIN,
      ...(process.env.PREVIEW_ALLOWED_HOSTS || '').split(',').map((host) => host.trim()),
    ].filter(Boolean),
>>>>>>> 0fa40e72b2429d23479b50ee5c300f077f3a2785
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
  preview: {
    host: '0.0.0.0',
    port: process.env.PORT ? Number(process.env.PORT) : 4173,
    allowedHosts: [
      'reileo-logistics-services-production.up.railway.app',
      process.env.RAILWAY_PUBLIC_DOMAIN,
      ...(process.env.PREVIEW_ALLOWED_HOSTS || '').split(',').map((host) => host.trim()),
    ].filter(Boolean),
  },
})
