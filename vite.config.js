import { defineConfig } from 'vite'
import path from 'path'

export default defineConfig({
    css: {
        postcss: './postcss.config.js'
    },
    build: {
        outDir: 'dist',
        emptyOutDir: true,
        rollupOptions: {
            input: path.resolve(__dirname, 'src/index.js'),
            output: {
                entryFileNames: 'app.js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name && assetInfo.name.endsWith('.css')) {
                        return 'app.css'
                    }
                    return '[name][extname]'
                }
            }
        }
    }
})