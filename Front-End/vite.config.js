import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// endereco do back-end (Fat-Free) rodando no XAMPP
// se a pasta do projeto tiver outro nome dentro do htdocs, troque aqui
const BACKEND = 'http://localhost/ProjetoJuridico/Back-End/public'

export default defineConfig({
  plugins: [react()],
  server: {
    port: 5173,
    // tudo que comecar com /api vai para o back-end
    proxy: {
      '/api': {
        target: BACKEND,
        changeOrigin: true,
        rewrite: (caminho) => caminho.replace(/^\/api/, ''),
      },
    },
  },
})
