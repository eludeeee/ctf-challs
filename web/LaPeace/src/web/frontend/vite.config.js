import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import obfuscator from 'vite-plugin-javascript-obfuscator'

export default defineConfig({
  plugins: [
    react(),
    obfuscator({
      include: ['**/api/internalClient.js'],
      exclude: [/node_modules/],
      apply: 'build',
      options: {
        compact: true,
        stringArray: true,
        stringArrayEncoding: ['base64'],
        stringArrayThreshold: 1,
        stringArrayIndexShift: true,
        stringArrayWrappersType: 'function',
        splitStrings: true,
        splitStringsChunkLength: 4,
        identifierNamesGenerator: 'hexadecimal',
        numbersToExpressions: true,
        transformObjectKeys: true,
      },
    }),
  ],
  build: {
    sourcemap: false,
    rollupOptions: {
      treeshake: false,
      output: {
        entryFileNames: 'assets/main.[hash].js',
        chunkFileNames: 'assets/[name].[hash].js',
        assetFileNames: 'assets/[name].[hash][extname]',
      },
    },
  },
  server: { port: 5173 },
})
