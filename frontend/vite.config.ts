import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vite.dev/config/
export default defineConfig(() => {
  const backendProxyTarget = process.env.BACKEND_PROXY_TARGET ?? 'http://localhost:8080'

  return {
    plugins: [react()],
    server: {
      proxy: {
        '/items': {
          target: backendProxyTarget,
          changeOrigin: true,
        },
      },
    },
  }
})
