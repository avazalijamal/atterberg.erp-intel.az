import { defineConfig } from 'vite';
export default defineConfig({
  base: '/app/',
  publicDir: false,
  build: {
    outDir: 'public/app',
    emptyOutDir: true,
    rollupOptions: {
      onwarn(warning, warn) {
        if (warning.code === 'MODULE_LEVEL_DIRECTIVE' && warning.message.includes('"use client"') && warning.id?.includes('node_modules')) return;
        warn(warning);
      },
    },
  },
  server: { proxy: { '/api': 'http://127.0.0.1:8000' } },
});
