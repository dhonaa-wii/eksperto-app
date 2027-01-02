// Builds resources/data/psgc/boundaries from the barangay shapes in https://github.com/faeldon/philippines-json-maps (MIT).
// Usage: node scripts/build-barangay-boundaries.mjs <folder with the bgysubmuns-municity-*.json files>
import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const shapesDir = process.argv[2];
if (!shapesDir) throw new Error('Give the folder that holds the barangay GeoJSON files.');
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const areasDir = path.join(root, 'resources/data/psgc/areas');
const outputDir = path.join(root, 'resources/data/psgc/boundaries');

// GeoJSON stores longitude first; Leaflet needs latitude first. Five decimals is about 1 meter.
const round = value => Number(value.toFixed(5));
const TOLERANCE_METERS = 8;
const METERS_PER_DEGREE = 111320;

function distanceToLine([lng, lat], [lng1, lat1], [lng2, lat2]) {
    const scale = Math.cos(lat1 * Math.PI / 180);
    const [x, y, dx, dy] = [(lng - lng1) * scale, lat - lat1, (lng2 - lng1) * scale, lat2 - lat1];
    const along = dx || dy ? Math.max(0, Math.min(1, (x * dx + y * dy) / (dx * dx + dy * dy))) : 0;
    return Math.hypot(x - along * dx, y - along * dy) * METERS_PER_DEGREE;
}

// Douglas-Peucker: drops points that move the line by less than the tolerance.
function simplify(points) {
    let farthest = 0;
    let index = 0;
    for (let i = 1; i < points.length - 1; i++) {
        const distance = distanceToLine(points[i], points[0], points.at(-1));
        if (distance > farthest) [farthest, index] = [distance, i];
    }
    if (farthest <= TOLERANCE_METERS) return [points[0], points.at(-1)];
    return [...simplify(points.slice(0, index + 1)).slice(0, -1), ...simplify(points.slice(index))];
}

function toLeaflet(ring) {
    const simplified = simplify(ring);
    return (simplified.length > 3 ? simplified : ring).map(([lng, lat]) => [round(lat), round(lng)]);
}

const boundaries = new Map();
for (const file of await readdir(shapesDir)) {
    const { features } = JSON.parse(await readFile(path.join(shapesDir, file), 'utf8'));
    for (const { geometry, properties } of features) {
        if (properties.geo_level !== 'Bgy' || !geometry) continue;
        const polygons = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.coordinates;
        boundaries.set(String(properties.adm4_psgc).padStart(10, '0'), polygons.map(rings => rings.map(toLeaflet)));
    }
}

// Provinces that moved to another region kept the last 8 digits of their codes.
const bySuffix = new Map();
for (const [code, boundary] of boundaries) bySuffix.set(code.slice(2), bySuffix.has(code.slice(2)) ? null : boundary);

// One file for each city or municipality, named by the first 7 digits of its barangay codes.
const files = new Map();
const missing = [];
for (const file of await readdir(areasDir)) {
    const { cities } = JSON.parse(await readFile(path.join(areasDir, file), 'utf8'));
    for (const [code, name] of cities.flatMap(city => city.barangays)) {
        const boundary = boundaries.get(code) ?? bySuffix.get(code.slice(2));
        if (!boundary) {
            missing.push(`${code} ${name}`);
            continue;
        }
        const key = code.slice(0, 7);
        if (!files.has(key)) files.set(key, {});
        files.get(key)[code] = boundary;
    }
}
await mkdir(outputDir, { recursive: true });
for (const [key, content] of files) await writeFile(path.join(outputDir, `${key}.json`), JSON.stringify(content));
console.log(`Wrote ${files.size} files. Barangays without a boundary: ${missing.join(', ') || 'none'}`);
