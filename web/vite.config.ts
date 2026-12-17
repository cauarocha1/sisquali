import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

export default defineConfig({
  plugins: [react()],
  server: {
    host: true,
    port: 5173,
    // Polling: no Docker com Windows, a pasta montada não avisa mudanças de arquivo.
    watch: { usePolling: process.env.VITE_POLLING === 'true' },
    // A tela chama /api/... e o Vite repassa para o Laravel: sem CORS.
    proxy: { '/api': process.env.API_URL ?? 'http://localhost:8000' },
  },
})
