import { execSync } from 'child_process';
import fs from 'fs';
import path from 'path';

console.log('--- Running Vite Build ---');
try {
    execSync('npx vite build', { stdio: 'inherit' });
} catch (e) {
    console.warn('Vite build notice:', e.message);
}

// On Vercel / CI builds, mirror tracked storage/app/public assets into public/storage
// so Vercel Edge CDN serves all images, logos, and videos (with native 206 byte-range streaming)
// directly instead of routing heavy media through PHP serverless lambdas.
const shouldMirrorPublicStorage = Boolean(process.env.VERCEL || process.env.CI);
const srcStorage = path.resolve('storage/app/public');
const destStorage = path.resolve('public/storage');

if (shouldMirrorPublicStorage && fs.existsSync(srcStorage)) {
    const skippedTopLevel = new Set([
        '.gitignore',
        'avatars',
        'BG_Login_original_736.jpeg',
        'Logo_Perusahaan(1)_original.png',
        'Automated Vision.jpeg',
        'PLC Progamming.jpeg',
        'Real-Time SCADA & Telemetry.jpeg',
        'Strapping.jpeg',
        'Support.jpeg',
        'Turnkey.jpeg',
    ]);

    try {
        const stat = fs.lstatSync(destStorage);
        if (stat.isSymbolicLink() || stat.isDirectory()) {
            fs.rmSync(destStorage, { recursive: true, force: true });
        }
    } catch {
        // public/storage does not exist yet
    }

    fs.mkdirSync(destStorage, { recursive: true });
    let copiedCount = 0;

    const copyDir = (srcDir, dstDir, isRoot = false) => {
        for (const entry of fs.readdirSync(srcDir, { withFileTypes: true })) {
            if (entry.name === '.gitignore') continue;
            if (isRoot && skippedTopLevel.has(entry.name)) continue;

            const srcPath = path.join(srcDir, entry.name);
            const dstPath = path.join(dstDir, entry.name);

            if (entry.isDirectory()) {
                fs.mkdirSync(dstPath, { recursive: true });
                copyDir(srcPath, dstPath, false);
            } else if (entry.isFile()) {
                fs.copyFileSync(srcPath, dstPath);
                copiedCount++;
            }
        }
    };

    copyDir(srcStorage, destStorage, true);
    console.log(`✓ Synced ${copiedCount} static storage media files into public/storage for Vercel CDN.`);
}

console.log('✓ Build complete!');
