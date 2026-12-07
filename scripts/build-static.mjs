// Builds the self-hosted vendor files and the precompiled Tailwind v3 stylesheet.
// The layout used to load these from CDNs at runtime (including the Tailwind Play CDN,
// which compiled CSS in the browser on every page); serving them from our own origin
// with long cache headers is what keeps navigation fast.
import { execFileSync } from 'node:child_process';
import { copyFileSync, cpSync, mkdirSync, writeFileSync } from 'node:fs';
import { dirname } from 'node:path';
import { createRequire } from 'node:module';
import { transformSync } from 'esbuild';
import { readFileSync } from 'node:fs';

const require = createRequire(import.meta.url);
const vendor = 'public/vendor';
mkdirSync(vendor, { recursive: true });
mkdirSync('public/css', { recursive: true });

const minify = (src, out, loader = 'js') => {
    const { code } = transformSync(readFileSync(src, 'utf8'), { minify: true, loader, legalComments: 'none' });
    writeFileSync(out, code);
};

minify(require.resolve('@hotwired/turbo/dist/turbo.es2017-umd.js'), `${vendor}/turbo-8.0.0.min.js`);
minify(require.resolve('nprogress/nprogress.js'), `${vendor}/nprogress-0.2.0.min.js`);
minify(require.resolve('nprogress/nprogress.css'), `${vendor}/nprogress-0.2.0.min.css`, 'css');
copyFileSync(require.resolve('apexcharts/dist/apexcharts.min.js'), `${vendor}/apexcharts-4.7.0.min.js`);

// Font Awesome 6.0.0 (same version the layout used from cdnjs): css/ and webfonts/ side by side,
// because all.min.css references ../webfonts/.
const fa = dirname(require.resolve('@fortawesome/fontawesome-free/package.json'));
cpSync(`${fa}/css/all.min.css`, `${vendor}/fontawesome-6.0.0/css/all.min.css`);
cpSync(`${fa}/webfonts`, `${vendor}/fontawesome-6.0.0/webfonts`, { recursive: true });

// Same output as the Play CDN gave (Tailwind v3, default config), compiled ahead of time.
execFileSync(process.execPath, [
    require.resolve('tailwindcss-v3/lib/cli.js'),
    '-c', 'tailwind.v3.config.cjs',
    '-i', 'resources/css/tailwind-v3.css',
    '-o', 'public/css/tailwind-v3.css',
    '--minify',
], { stdio: 'inherit' });
