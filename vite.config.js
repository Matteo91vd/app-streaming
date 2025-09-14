import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vite.dev/config/
export default defineConfig({
  plugins: [react()],
  root: './public',  // ← Dice a Vite che la root è public/
  build: {
    outDir: '../dist'  // ← Build nella cartella parent
  }
})
