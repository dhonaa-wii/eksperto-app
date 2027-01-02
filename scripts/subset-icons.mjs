import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import * as fontkit from 'fontkit';
import subsetFont from 'subset-font';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const input = path.join(root, 'node_modules/material-symbols/material-symbols-outlined.woff2');
const output = path.join(root, 'resources/fonts/material-symbols-outlined.woff2');
const sourceDirs = ['resources/views', 'resources/js', 'app', 'config', 'database'];

const source = await readFile(input);
const font = fontkit.create(source);

const words = new Set();
for (const dir of sourceDirs) {
    for (const entry of await readdir(path.join(root, dir), { recursive: true, withFileTypes: true })) {
        if (!entry.isFile() || !/\.(php|js)$/.test(entry.name)) continue;
        const text = await readFile(path.join(entry.parentPath, entry.name), 'utf8');
        for (const word of text.match(/[a-z0-9_]{2,}/g) ?? []) words.add(word);
    }
}

function symbolFor(target, word) {
    const { glyphs } = target.layout(word);
    return glyphs.length === 1 && target.stringsForGlyph(glyphs[0].id).find(text => text.codePointAt(0) > 0x7f);
}

// Any word that is also an icon name is kept, so names chosen in PHP or JavaScript are included.
const icons = new Map([...words].map(word => [word, symbolFor(font, word)]).filter(([, symbol]) => symbol));

// Without noLayoutClosure, keeping a-z would keep every icon those letters can spell.
const subset = await subsetFont(source, `abcdefghijklmnopqrstuvwxyz0123456789_${[...icons.values()].join('')}`, {
    targetFormat: 'woff2',
    noLayoutClosure: true,
    variationAxes: { FILL: 0, GRAD: 0, wght: 400 },
});

const subsetFontFile = fontkit.create(subset);
const missing = [...icons].filter(([word, symbol]) => symbolFor(subsetFontFile, word) !== symbol).map(([word]) => word);
if (missing.length) throw new Error(`Icons missing from the subset: ${missing.join(', ')}`);

await mkdir(path.dirname(output), { recursive: true });
await writeFile(output, subset);
console.log(`Icon font: ${icons.size} icons, ${Math.round(subset.length / 1024)} KB`);
