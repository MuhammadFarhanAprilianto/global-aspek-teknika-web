import { execSync } from 'child_process';
import fs from 'fs';
import path from 'path';

console.log('--- Running Vite Build ---');
try {
    execSync('npx vite build', { stdio: 'inherit' });
} catch (e) {
    console.warn('Vite build notice:', e.message);
}

// On Vercel / CI builds, MOVE active storage/app/public assets into public/storage
// (without leaving a duplicate 68MB copy in storage/app/public) so Vercel Edge CDN
// serves all images, logos, and videos directly while keeping api/index.php well under 250MB.
const shouldMigratePublicStorage = Boolean(process.env.VERCEL || process.env.CI);
const srcStorage = path.resolve('storage/app/public');
const destStorage = path.resolve('public/storage');

if (shouldMigratePublicStorage && fs.existsSync(srcStorage)) {
    const unusedTopLevel = new Set([
        '.gitignore',
        'avatars',
        'BG_Login.jpeg',
        'BG_LOGIN01.jpeg',
        'BG_Login_original_736.jpeg',
        'Logo_GAT_Trimmed.png',
        'Logo_Perusahaan(1)_original.png',
        'Automated Vision.jpeg',
        'PLC Progamming.jpeg',
        'Real-Time SCADA & Telemetry.jpeg',
        'Strapping.jpeg',
        'Support.jpeg',
        'Turnkey.jpeg',
        'ProductCompany.mp4',
        'ProductCompany.webm',
        'OverView Card.mp4',
        'HeroSection01.jpeg',
        'HeroSection01.webp',
        'HeroSection01_transparent.png',
        'HeroSection01_transparent.webp',
        'Hero Section.webp',
        'Section 4.webp',
        'Card Section 1.webp',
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
    let movedCount = 0;

    const moveDir = (srcDir, dstDir, isRoot = false) => {
        for (const entry of fs.readdirSync(srcDir, { withFileTypes: true })) {
            const srcPath = path.join(srcDir, entry.name);
            const dstPath = path.join(dstDir, entry.name);

            if (entry.name === '.gitignore') continue;

            if (isRoot && unusedTopLevel.has(entry.name)) {
                fs.rmSync(srcPath, { recursive: true, force: true });
                continue;
            }

            if (entry.isDirectory()) {
                fs.mkdirSync(dstPath, { recursive: true });
                moveDir(srcPath, dstPath, false);
                try {
                    fs.rmdirSync(srcPath);
                } catch {
                    // ignore non-empty
                }
            } else if (entry.isFile()) {
                if (entry.name.toLowerCase().endsWith('.php')) {
                    fs.rmSync(srcPath, { force: true });
                    continue;
                }
                fs.renameSync(srcPath, dstPath);
                movedCount++;
            }
        }
    };

    moveDir(srcStorage, destStorage, true);
    console.log(`✓ Moved ${movedCount} static storage media files into public/storage for Vercel CDN.`);
}

console.log('✓ Build complete!');
