import { copyFileSync, mkdirSync } from 'node:fs';
const files = [
	['literata', 'literata-cyrillic-opsz-normal'],
	['literata', 'literata-latin-opsz-normal'],
	['manrope', 'manrope-cyrillic-wght-normal'],
	['manrope', 'manrope-latin-wght-normal'],
	['inter', 'inter-cyrillic-wght-normal'],
	['inter', 'inter-latin-wght-normal'],
];
mkdirSync('assets/fonts', { recursive: true });
for (const [pkg, f] of files) {
	copyFileSync(`node_modules/@fontsource-variable/${pkg}/files/${f}.woff2`, `assets/fonts/${f}.woff2`);
}
