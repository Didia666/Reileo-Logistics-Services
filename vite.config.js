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
    allowedHosts: [
      'reileo-logistics-services-production.up.railway.app',
      process.env.RAILWAY_PUBLIC_DOMAIN,
      ...(process.env.PREVIEW_ALLOWED_HOSTS || '').split(',').map((host) => host.trim()),
    ].filter(Boolean),
    port: 5173,
    proxy: {
      '/api': {
        target: 'http://localhost:80',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/api/, '/Reileo_Logistics_Services/backend/api'),
      },
      '/images': {
        target: 'http://localhost:80',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/images/, '/Reileo_Logistics_Services/backend/images'),
      },
      '/backend/images': {
        target: 'http://localhost:80',
        changeOrigin: true,
        rewrite: (path) => path.replace(/^\/backend\/images/, '/Reileo_Logistics_Services/backend/images'),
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
