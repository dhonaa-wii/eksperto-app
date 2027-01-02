// Builds resources/data/psgc/bounds.json, used to find the barangay of a map pin without reading every boundary file.
// Usage: node scripts/build-barangay-bounds.mjs (after build-barangay-boundaries.mjs)
import { readdir, readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const data = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../resources/data/psgc');
const readJson = async file => JSON.parse(await readFile(path.join(data, file), 'utf8'));

const parents = new Map();
for (const region of (await readJson('index.json')).regions) {
    for (const area of [...region.provinces, ...region.independent]) {
        const { kind, cities } = await readJson(`areas/${area.code}.json`);
        for (const city of cities) {
            const codes = { region: region.code, area: area.code, ...(kind !== 'independent_city' && { city: city.code }) };
            for (const [barangay] of city.barangays) {
                const key = barangay.slice(0, 7);
                const known = parents.get(key);
                if (known && JSON.stringify(known) !== JSON.stringify(codes)) throw new Error(`${key} belongs to two cities.`);
                parents.set(key, codes);
            }
        }
    }
}

const bounds = {};
for (const file of await readdir(path.join(data, 'boundaries'))) {
    const key = path.basename(file, '.json');
    const box = [Infinity, Infinity, -Infinity, -Infinity];
    for (const [lat, lng] of Object.values(await readJson(`boundaries/${file}`)).flat(3)) {
        box[0] = Math.min(box[0], lat);
        box[1] = Math.min(box[1], lng);
        box[2] = Math.max(box[2], lat);
        box[3] = Math.max(box[3], lng);
    }
    bounds[key] = { box, codes: parents.get(key) };
}
await writeFile(path.join(data, 'bounds.json'), JSON.stringify(bounds));
console.log(`Wrote the bounds of ${Object.keys(bounds).length} cities and municipalities.`);
