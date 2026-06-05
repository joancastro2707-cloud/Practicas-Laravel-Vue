import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'
import { visualizer } from 'rollup-plugin-visualizer'
import path from 'path'

export default defineConfig({
  plugins: [
    vue(),
    vueDevTools(),

    // 📊 Genera automáticamente el reporte de peso al compilar
    visualizer({
      filename: 'stats.html',
      open: false
    })
  ],

  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src')
    }
  },

  // 🧪 Configuración para Vitest
  test: {
    environment: 'jsdom',
    globals: true
  }
})