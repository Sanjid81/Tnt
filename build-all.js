const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

console.log('🚀 Starting build process...');

try {
    // 1. Build Tailwind CSS
    console.log('📦 Building Tailwind CSS...');
    execSync('npx tailwindcss -i ./src/styles/tailwind.css -o ./dist/app.css --minify', {
        stdio: 'inherit',
        cwd: __dirname
    });

    console.log('✅ Tailwind CSS built successfully');

    // 2. Build with Vite
    console.log('⚡ Building with Vite...');
    execSync('npx vite build', {
        stdio: 'inherit',
        cwd: __dirname
    });

    console.log('✅ Vite build completed');

    // 3. Check output
    console.log('📁 Checking dist folder...');
    const distPath = path.join(__dirname, 'dist');
    if (fs.existsSync(distPath)) {
        const files = fs.readdirSync(distPath);
        console.log('Files in dist folder:');
        files.forEach(file => {
            const filePath = path.join(distPath, file);
            const stats = fs.statSync(filePath);
            console.log(`  ${file} - ${(stats.size / 1024).toFixed(2)} KB`);
        });

        // Check app.css content
        const cssPath = path.join(distPath, 'app.css');
        if (fs.existsSync(cssPath)) {
            const content = fs.readFileSync(cssPath, 'utf8');
            console.log('\n📝 First 200 chars of app.css:');
            console.log(content.substring(0, 200) + '...');
        }
    }

    console.log('\n🎉 Build completed successfully!');
} catch (error) {
    console.error('❌ Build failed:', error.message);
    process.exit(1);
}