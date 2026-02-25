import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vite.dev/config/
// base: '/' en dev (localhost:5173), '/opera360/' en build (producción)
export default defineConfig(({ command }) => ({
  plugins: [react()],
  base: command === 'build' ? '/opera360/' : '/',
  build: {
    outDir: 'dist',
    assetsDir: 'assets',
  },
}))
