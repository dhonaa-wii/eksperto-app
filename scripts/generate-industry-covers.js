// Generates one 640x360 SVG cover per industry into the directory given as argv[2].
const fs = require('fs');
const path = require('path');
const out = process.argv[2];

const C = {
  navy: '#003553', blue: '#164C70', night: '#153348', ink: '#001E30', teal: '#006874',
  aqua: '#7DEDFE', cyan: '#96F0FF', cool: '#65D6E7', forest: '#265211', deep: '#113A00',
  growth: '#BCF19E', growthDim: '#A1D585', white: '#F6F9FF', pale: '#CBE6FF', pale2: '#E1F0FF',
  sky: '#287EAF', sun: '#FFE7A8', tan: '#D8C48E', tanDark: '#A8925A', grey: '#72787F', greyLight: '#C1C7CF',
};

const SKIES = {
  navy: ['#002B44', '#0D3F62'],
  harbor: ['#001E30', '#164C70'],
  teal: ['#003553', '#00606B'],
  forest: ['#0B2A1E', '#1D4A3A'],
  dawn: ['#0D3F62', '#3B8DBE'],
  aqua: ['#003553', '#0F7C86'],
  dusk: ['#153348', '#2F6F8F'],
};

function rng(seed) {
  let s = seed;
  return () => ((s = (s * 9301 + 49297) % 233280) / 233280);
}

function ridge(rand, baseY, amp, step) {
  let d = `M0 ${baseY}`;
  for (let x = step; x <= 640 + step; x += step) {
    const peak = baseY - amp * (0.35 + rand() * 0.65);
    d += ` Q${x - step / 2} ${peak.toFixed(0)} ${x} ${(baseY - rand() * amp * 0.3).toFixed(0)}`;
  }
  return d + ' V360 H0Z';
}

function skyline(rand) {
  let s = '';
  for (let x = 0; x < 640; x += 26 + Math.floor(rand() * 20)) {
    const w = 16 + Math.floor(rand() * 18);
    const h = 18 + Math.floor(rand() * 46);
    s += `<rect x="${x}" y="${262 - h}" width="${w}" height="${h + 20}"/>`;
  }
  return `<g fill="${C.sky}" opacity=".32">${s}</g>`;
}

function telemetry(rand) {
  const pts = Array.from({ length: 4 }, (_, i) => [40 + i * 150 + rand() * 60, 34 + rand() * 60]);
  const line = pts.map(([x, y], i) => `${i ? 'L' : 'M'}${x.toFixed(0)} ${y.toFixed(0)}`).join(' ');
  return `<path d="${line}" stroke="${C.cool}" stroke-opacity=".35" stroke-dasharray="4 6" fill="none"/>` +
    pts.map(([x, y]) => `<circle cx="${x.toFixed(0)}" cy="${y.toFixed(0)}" r="3" fill="${C.aqua}" opacity=".45"/>`).join('');
}

function cover(i, sky, scene, opts = {}) {
  const rand = rng(i * 7919 + 17);
  const [top, bottom] = SKIES[sky];
  const ground = opts.ground || `<path d="M0 302 C150 290 300 308 460 298 S600 292 640 300 V360 H0Z" fill="url(#f)"/>`;
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360" preserveAspectRatio="xMidYMid slice">` +
    `<defs><linearGradient id="s" x2="0" y2="1"><stop stop-color="${top}"/><stop offset="1" stop-color="${bottom}"/></linearGradient>` +
    `<linearGradient id="b" x2="0" y2="1"><stop stop-color="#3D6C29"/><stop offset="1" stop-color="${C.deep}"/></linearGradient>` +
    `<linearGradient id="f" x2="0" y2="1"><stop stop-color="#54833D"/><stop offset="1" stop-color="#285C36"/></linearGradient>` +
    `<pattern id="g" width="32" height="32" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.2" fill="${C.aqua}" opacity=".22"/></pattern></defs>` +
    `<rect width="640" height="360" fill="url(#s)"/><rect width="640" height="360" fill="url(#g)"/>` +
    `<ellipse cx="320" cy="250" rx="380" ry="120" fill="${opts.glow || C.cool}" opacity=".16"/>` +
    telemetry(rand) + (opts.before || '') + (opts.noSkyline ? '' : skyline(rand)) +
    `<path d="${ridge(rand, 286, 70, 160)}" fill="url(#b)" opacity=".92"/>` +
    ground + scene + `</svg>`;
}

const tuft = (x, y, c = C.growth) =>
  `<path d="M${x} ${y}q-2-12-9-16M${x} ${y}q0-14 2-20M${x} ${y}q3-11 10-15" stroke="${c}" stroke-width="3" stroke-linecap="round" fill="none"/>`;
const box = (x, y, w, h, c = C.tan) =>
  `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="3" fill="${c}"/><path d="M${x + w / 2} ${y}v${h}" stroke="${C.tanDark}" stroke-width="3"/>`;
const tree = (x, y, s = 1) =>
  `<rect x="${x - 4 * s}" y="${y - 34 * s}" width="${8 * s}" height="${34 * s}" fill="#5B4A2B"/><circle cx="${x}" cy="${y - 50 * s}" r="${24 * s}" fill="${C.growthDim}"/><circle cx="${x + 12 * s}" cy="${y - 40 * s}" r="${16 * s}" fill="#7FB565"/>`;
const sun = (x, y, r = 30) =>
  `<circle cx="${x}" cy="${y}" r="${r + 16}" fill="${C.sun}" opacity=".15"/><circle cx="${x}" cy="${y}" r="${r}" fill="${C.sun}" opacity=".9"/>`;
const gear = (cx, cy, r, c, teeth = 10) => {
  let d = '';
  for (let k = 0; k < teeth; k++) {
    const a = (k / teeth) * Math.PI * 2;
    d += `<rect x="${(cx - 7).toFixed(1)}" y="${(cy - r - 10).toFixed(1)}" width="14" height="${r * 0.4 + 10}" rx="3" transform="rotate(${(a * 180 / Math.PI).toFixed(1)} ${cx} ${cy})"/>`;
  }
  return `<g fill="${c}">${d}<circle cx="${cx}" cy="${cy}" r="${r}"/></g><circle cx="${cx}" cy="${cy}" r="${r * 0.38}" fill="url(#s)"/>`;
};
const shadow = (cx, y, w) => `<ellipse cx="${cx}" cy="${y}" rx="${w}" ry="7" fill="${C.ink}" opacity=".25"/>`;

const scenes = {
  agriculture: ['dawn', () =>
    sun(500, 96) +
    `<path d="M0 312 C160 300 320 318 640 306" stroke="${C.growth}" stroke-width="4" fill="none" opacity=".7"/>` +
    `<path d="M0 330 C180 318 340 338 640 324" stroke="${C.growth}" stroke-width="4" fill="none" opacity=".6"/>` +
    `<path d="M0 350 C200 338 360 358 640 344" stroke="${C.growth}" stroke-width="4" fill="none" opacity=".5"/>` +
    shadow(200, 300, 70) +
    `<path d="M150 300V258M250 300V258" stroke="#5B4A2B" stroke-width="6"/>` +
    `<rect x="140" y="214" width="120" height="48" fill="${C.tan}"/><rect x="188" y="228" width="24" height="34" fill="#5B4A2B"/>` +
    `<path d="M120 220 L200 166 L280 220Z" fill="#C2A866"/><path d="M134 212 L200 172 L266 212" stroke="${C.tanDark}" stroke-width="3" fill="none"/>` +
    [330, 370, 410, 450, 490, 530].map((x, k) => tuft(x, 304 + (k % 2) * 4) + tuft(x + 18, 326 + (k % 2) * 3, C.growthDim)).join('') +
    `<path d="M560 300c0-24 30-24 30 0z" fill="${C.tan}"/><path d="M560 300h30l-4 18h-22z" fill="${C.tanDark}"/>`],

  construction: ['navy', () =>
    `<g stroke="${C.aqua}" stroke-width="4" fill="none"><path d="M170 300V92M196 300V92"/>` +
    [110, 140, 170, 200, 230, 260].map(y => `<path d="M170 ${y + 30}L196 ${y}"/>`).join('') +
    `<path d="M120 92H500M120 108H500"/>` +
    [150, 210, 270, 330, 390, 450].map(x => `<path d="M${x} 108L${x + 30} 92"/>`).join('') + `</g>` +
    `<path d="M170 92L196 60L222 92" stroke="${C.aqua}" stroke-width="4" fill="none"/>` +
    `<rect x="100" y="96" width="30" height="24" fill="${C.pale}"/>` +
    `<path d="M410 108V176" stroke="${C.pale}" stroke-width="2"/><path d="M402 176h16l-8 10z" fill="${C.pale}"/>` +
    `<rect x="360" y="186" width="100" height="10" fill="${C.cool}"/>` +
    `<g stroke="${C.pale}" stroke-width="6"><path d="M300 300V200M380 300V200M460 300V200M300 200H460M300 250H460"/></g>` +
    `<rect x="300" y="250" width="80" height="50" fill="${C.blue}"/><rect x="314" y="262" width="20" height="16" fill="${C.aqua}"/><rect x="346" y="262" width="20" height="16" fill="${C.aqua}"/>` +
    shadow(250, 302, 30) + `<path d="M222 298a28 26 0 0 1 56 0z" fill="${C.sun}"/><rect x="214" y="294" width="72" height="8" rx="4" fill="#E9C873"/><rect x="246" y="272" width="8" height="24" fill="#E9C873"/>` +
    `<path d="M520 300l12-40 12 40z" fill="${C.white}"/><path d="M524 288h16" stroke="${C.teal}" stroke-width="6"/>`],

  household: ['dawn', () =>
    tree(140, 300, 1.2) + shadow(330, 302, 110) +
    `<rect x="250" y="196" width="160" height="104" fill="${C.white}"/>` +
    `<path d="M230 202L330 132L430 202Z" fill="${C.blue}"/><rect x="384" y="146" width="18" height="34" fill="${C.blue}"/>` +
    `<rect x="312" y="236" width="36" height="64" rx="3" fill="${C.teal}"/><circle cx="340" cy="270" r="3" fill="${C.aqua}"/>` +
    `<rect x="266" y="222" width="32" height="30" rx="2" fill="${C.aqua}"/><rect x="362" y="222" width="32" height="30" rx="2" fill="${C.aqua}"/>` +
    `<path d="M282 222v30M266 237h32M378 222v30M362 237h32" stroke="${C.white}" stroke-width="3"/>` +
    `<path d="M470 302L500 186" stroke="${C.tanDark}" stroke-width="6" stroke-linecap="round"/><path d="M452 300l18-44 30 10-12 40z" fill="${C.sun}"/>` +
    `<path d="M520 270h40l-6 32h-28z" fill="${C.cool}"/><path d="M518 270h44" stroke="${C.teal}" stroke-width="5"/>` +
    `<g stroke="${C.white}" stroke-width="5" opacity=".8"><path d="M40 300v-30M70 300v-30M100 300v-30M30 282h80"/></g>`],

  repair: ['harbor', () =>
    gear(430, 160, 62, C.teal, 12) + gear(520, 230, 34, C.cool, 9) +
    `<g transform="rotate(-40 320 190)"><rect x="306" y="110" width="28" height="170" rx="10" fill="${C.pale}"/>` +
    `<path d="M290 110a30 30 0 1 1 60 0v14h-16v-22h-28v22h-16z" fill="${C.pale}"/></g>` +
    `<g transform="rotate(40 320 190)"><rect x="310" y="96" width="20" height="100" rx="3" fill="${C.greyLight}"/><path d="M314 96h12l-6-22z" fill="${C.greyLight}"/>` +
    `<rect x="302" y="196" width="36" height="92" rx="14" fill="${C.sun}"/><path d="M312 216v52M328 216v52" stroke="#E9C873" stroke-width="4"/></g>` +
    shadow(160, 302, 70) + `<rect x="96" y="246" width="128" height="56" rx="6" fill="${C.teal}"/><path d="M136 246v-16h48v16" stroke="${C.pale}" stroke-width="7" fill="none"/>` +
    `<rect x="96" y="262" width="128" height="8" fill="${C.blue}"/><rect x="150" y="258" width="20" height="16" rx="3" fill="${C.pale}"/>`],

  retail: ['teal', () =>
    shadow(320, 302, 160) +
    `<rect x="180" y="150" width="280" height="150" fill="${C.white}"/><rect x="170" y="120" width="300" height="34" rx="4" fill="${C.blue}"/>` +
    `<rect x="290" y="128" width="60" height="18" rx="9" fill="${C.aqua}"/>` +
    [0, 1, 2, 3, 4, 5, 6].map(k => `<path d="M${170 + k * 300 / 7} 154h${300 / 7}v20a${150 / 7} ${150 / 7} 0 0 1-${300 / 7} 0z" fill="${k % 2 ? C.white : C.teal}"/>`).join('') +
    `<path d="M170 154h300" stroke="${C.blue}" stroke-width="2"/>` +
    `<rect x="200" y="194" width="140" height="76" fill="${C.pale}"/><rect x="360" y="194" width="74" height="106" fill="${C.blue}"/><circle cx="422" cy="250" r="4" fill="${C.aqua}"/>` +
    box(214, 236, 34, 34) + box(254, 222, 30, 48, C.growthDim) + `<circle cx="310" cy="250" r="18" fill="${C.cool}"/>` +
    `<path d="M200 270h140" stroke="${C.blue}" stroke-width="5"/>` +
    shadow(530, 304, 40) + `<path d="M496 236h68l8 68h-84z" fill="${C.growth}"/><path d="M514 246v-14a16 16 0 0 1 32 0v14" stroke="${C.forest}" stroke-width="5" fill="none"/>` +
    `<path d="M100 220l26-26h30v30l-26 26z" fill="${C.sun}"/><circle cx="146" cy="204" r="4" fill="${C.ink}"/>`],

  food: ['navy', () =>
    `<g stroke="${C.pale}" stroke-width="5" stroke-linecap="round" fill="none" opacity=".7"><path d="M290 150c-14-18 14-28 0-46M326 146c-14-18 14-28 0-46M362 150c-14-18 14-28 0-46"/></g>` +
    shadow(326, 304, 150) + `<rect x="150" y="286" width="350" height="16" rx="4" fill="${C.tanDark}"/>` +
    `<path d="M240 188h172v64a40 40 0 0 1-40 40h-92a40 40 0 0 1-40-40z" fill="${C.greyLight}"/><rect x="230" y="176" width="192" height="16" rx="8" fill="${C.pale}"/>` +
    `<path d="M240 214h172" stroke="${C.grey}" stroke-width="3"/><rect x="212" y="200" width="28" height="12" rx="6" fill="${C.grey}"/><rect x="412" y="200" width="28" height="12" rx="6" fill="${C.grey}"/>` +
    `<path d="M308 176a18 10 0 0 1 36 0" fill="${C.grey}"/>` +
    `<path d="M440 260h70a35 26 0 0 1-70 0z" fill="${C.white}" transform="translate(0 0)"/><circle cx="475" cy="258" r="20" fill="${C.sun}" opacity=".85"/>` +
    `<path d="M120 286V196M132 286V196" stroke="${C.pale}" stroke-width="5" stroke-linecap="round"/><path d="M126 230v56" stroke="${C.pale}" stroke-width="6"/>` +
    `<path d="M532 286v-62q24 6 0 36" stroke="${C.pale}" stroke-width="5" fill="none" stroke-linecap="round"/>`, { glow: C.sun }],

  tourism: ['dawn', () =>
    sun(470, 120, 34) +
    `<rect y="244" width="640" height="70" fill="${C.sky}"/><path d="M0 262h640M0 280h640" stroke="${C.cool}" stroke-dasharray="20 30" stroke-width="3" opacity=".6"/>` +
    `<path d="M390 256h120l-14 18h-92z" fill="${C.white}"/><path d="M446 256V200l40 46z" fill="${C.pale}"/><path d="M370 266q80 12 160 0" stroke="${C.white}" stroke-width="4" fill="none"/>`,
    { noSkyline: true, ground: `<path d="M0 306 C200 290 420 312 640 298 V360 H0Z" fill="#E8D9A6"/>`,
      after: '' }],

  manufacturing: ['harbor', () =>
    `<g fill="${C.pale}" opacity=".6"><circle cx="220" cy="110" r="14"/><circle cx="238" cy="92" r="18"/><circle cx="264" cy="80" r="14"/><circle cx="300" cy="126" r="12"/><circle cx="316" cy="108" r="16"/></g>` +
    `<rect x="206" y="128" width="26" height="80" fill="${C.greyLight}"/><rect x="288" y="146" width="24" height="62" fill="${C.greyLight}"/>` +
    shadow(320, 302, 170) + `<path d="M150 300V206l60-40v40l60-40v40l60-40v40l60-40v40l60-40v134z" fill="${C.blue}"/>` +
    [176, 236, 296, 356, 416].map(x => `<rect x="${x}" y="226" width="28" height="22" fill="${C.aqua}"/>`).join('') +
    `<rect x="276" y="258" width="48" height="42" fill="${C.teal}"/>` +
    `<rect x="120" y="318" width="400" height="12" rx="6" fill="${C.greyLight}"/>` +
    [140, 200, 260, 320, 380, 440, 500].map(x => `<circle cx="${x}" cy="324" r="4" fill="${C.grey}"/>`).join('') +
    box(160, 290, 30, 28) + box(250, 286, 36, 32, C.growthDim) + box(350, 290, 30, 28) + box(440, 288, 34, 30, C.cool) +
    gear(540, 200, 26, C.cool, 8)],

  transport: ['navy', () =>
    `<path d="M120 130c60-50 140 10 200-10s100-60 180-20" stroke="${C.aqua}" stroke-width="3" stroke-dasharray="8 8" fill="none"/>` +
    `<path d="M500 64a22 22 0 0 1 22 22c0 18-22 38-22 38s-22-20-22-38a22 22 0 0 1 22-22z" fill="${C.growth}"/><circle cx="500" cy="86" r="8" fill="${C.forest}"/>` +
    `<circle cx="120" cy="130" r="8" fill="${C.aqua}"/>` +
    `<rect y="300" width="640" height="40" fill="#2D3B45"/><path d="M0 320h640" stroke="${C.white}" stroke-width="4" stroke-dasharray="28 22"/>` +
    `<rect x="196" y="188" width="180" height="104" rx="6" fill="${C.white}"/><path d="M220 216h80M220 236h50" stroke="${C.teal}" stroke-width="8" stroke-linecap="round"/>` +
    `<path d="M376 216h56l34 40v36h-90z" fill="${C.teal}"/><path d="M390 228h38l22 26h-60z" fill="${C.aqua}"/>` +
    `<rect x="188" y="284" width="282" height="10" rx="4" fill="${C.blue}"/>` +
    [236, 420].map(x => `<circle cx="${x}" cy="296" r="20" fill="${C.ink}"/><circle cx="${x}" cy="296" r="8" fill="${C.greyLight}"/>`).join('') +
    box(80, 262, 40, 38) + box(96, 228, 30, 34, C.growthDim) + box(516, 256, 44, 44)],

  education: ['forest', () =>
    `<rect x="170" y="80" width="300" height="170" rx="6" fill="#8A6B3F"/><rect x="182" y="92" width="276" height="146" fill="${C.forest}"/>` +
    `<g stroke="${C.white}" stroke-width="4" stroke-linecap="round" fill="none" opacity=".85"><path d="M206 130l16-26 16 26M212 120h20"/><path d="M254 104v26h12a7 7 0 0 0 0-14a6 6 0 0 0 0-12z"/><path d="M310 108a13 13 0 1 0 0 18"/>` +
    `<path d="M206 166h120M206 190h90M350 200l20-40 20 22 26-46"/></g>` +
    shadow(320, 304, 140) +
    `<path d="M200 300l120-20 120 20v-50l-120-20-120 20z" fill="${C.white}"/><path d="M320 230v70" stroke="${C.pale}" stroke-width="3"/>` +
    `<path d="M216 262l90-14M216 278l90-14M334 248l90 14M334 264l90 14" stroke="${C.pale}" stroke-width="3"/>` +
    `<path d="M470 226l60-22 60 22-60 22z" fill="${C.ink}"/><path d="M496 236v22q34 16 68 0v-22l-34 12z" fill="${C.night}"/><path d="M590 226v34" stroke="${C.sun}" stroke-width="3"/><circle cx="590" cy="262" r="5" fill="${C.sun}"/>` +
    `<g transform="rotate(-30 110 260)"><rect x="60" y="250" width="110" height="18" fill="${C.sun}"/><path d="M170 250l24 9-24 9z" fill="${C.tan}"/><rect x="48" y="250" width="12" height="18" fill="${C.cool}"/></g>`],

  technology: ['harbor', () =>
    `<g stroke="${C.cool}" stroke-width="3" fill="none" opacity=".6"><path d="M60 120h80l30 30h40M580 110h-80l-30 30h-30M60 210h60l20-20M580 220h-70l-20-20"/></g>` +
    [[60, 120], [580, 110], [60, 210], [580, 220]].map(([x, y]) => `<circle cx="${x}" cy="${y}" r="6" fill="${C.aqua}"/>`).join('') +
    shadow(320, 306, 160) +
    `<rect x="200" y="100" width="240" height="160" rx="10" fill="${C.blue}"/><rect x="214" y="114" width="212" height="132" rx="4" fill="${C.ink}"/>` +
    `<g stroke-width="7" stroke-linecap="round"><path d="M234 140h50" stroke="${C.aqua}"/><path d="M296 140h60" stroke="${C.growth}"/><path d="M250 162h80" stroke="${C.pale}"/><path d="M250 184h40" stroke="${C.cool}"/><path d="M302 184h70" stroke="${C.sun}"/><path d="M234 206h60" stroke="${C.growth}"/><path d="M234 226h30" stroke="${C.pale}"/></g>` +
    `<path d="M170 262h300l-20 40h-260z" fill="${C.pale}"/><rect x="290" y="268" width="60" height="8" rx="4" fill="${C.greyLight}"/>` +
    `<path d="M482 70a20 20 0 0 1 36-10a16 16 0 0 1 24 18a14 14 0 0 1-6 26h-52a18 18 0 0 1-2-34z" fill="${C.pale}" opacity=".85"/>`],

  creative: ['teal', () =>
    `<path d="M110 120C170 40 250 180 330 90" stroke="${C.aqua}" stroke-width="4" fill="none"/><path d="M110 120l40-50M330 90l-30 54" stroke="${C.pale}" stroke-width="2"/>` +
    [[110, 120], [330, 90]].map(([x, y]) => `<rect x="${x - 7}" y="${y - 7}" width="14" height="14" fill="${C.white}"/>`).join('') +
    [[150, 70], [300, 144]].map(([x, y]) => `<circle cx="${x}" cy="${y}" r="6" fill="${C.aqua}"/>`).join('') +
    shadow(240, 304, 90) +
    `<rect x="160" y="188" width="170" height="112" rx="12" fill="${C.ink}"/><rect x="186" y="172" width="50" height="22" rx="4" fill="${C.ink}"/>` +
    `<circle cx="250" cy="244" r="40" fill="${C.blue}"/><circle cx="250" cy="244" r="26" fill="${C.cool}"/><circle cx="242" cy="236" r="8" fill="${C.white}" opacity=".7"/><rect x="292" y="200" width="22" height="10" rx="3" fill="${C.sun}"/>` +
    shadow(460, 304, 80) +
    `<path d="M460 180c56 0 92 34 86 72-4 26-34 20-42 34-10 18-26 20-50 16-42-8-74-40-74-72 0-30 34-50 80-50z" fill="${C.white}"/>` +
    `<circle cx="420" cy="214" r="12" fill="${C.teal}"/><circle cx="460" cy="200" r="12" fill="${C.growthDim}"/><circle cx="502" cy="214" r="12" fill="${C.sun}"/><circle cx="516" cy="250" r="12" fill="${C.sky}"/><circle cx="440" cy="262" r="16" fill="${C.pale}"/>`],

  writing: ['navy', () =>
    shadow(290, 306, 120) +
    `<rect x="214" y="96" width="170" height="206" rx="6" fill="${C.pale}" transform="rotate(-6 300 200)"/>` +
    `<rect x="214" y="96" width="170" height="206" rx="6" fill="${C.white}"/>` +
    `<g stroke="${C.blue}" stroke-width="6" stroke-linecap="round" opacity=".55"><path d="M240 130h90M240 156h118M240 182h106M240 208h118M240 234h70"/></g>` +
    `<path d="M240 266h60" stroke="${C.teal}" stroke-width="6" stroke-linecap="round"/>` +
    `<g transform="rotate(40 420 200)"><rect x="408" y="110" width="24" height="130" rx="6" fill="${C.ink}"/><rect x="408" y="150" width="24" height="10" fill="${C.sun}"/><path d="M408 240h24l-12 34z" fill="${C.greyLight}"/></g>` +
    `<path d="M440 84h120a14 14 0 0 1 14 14v46a14 14 0 0 1-14 14h-80l-24 20v-20h-16a14 14 0 0 1-14-14v-46a14 14 0 0 1 14-14z" fill="${C.teal}"/>` +
    `<path d="M466 112h86M466 132h54" stroke="${C.white}" stroke-width="6" stroke-linecap="round"/>` +
    `<path d="M80 150h100a12 12 0 0 1 12 12v40a12 12 0 0 1-12 12h-20v18l-22-18h-58a12 12 0 0 1-12-12v-40a12 12 0 0 1 12-12z" fill="${C.growth}"/>` +
    `<path d="M100 176h70M100 194h44" stroke="${C.forest}" stroke-width="6" stroke-linecap="round"/>`],

  marketing: ['teal', () =>
    shadow(200, 304, 90) +
    `<path d="M130 190l120-60v150l-120-60z" fill="${C.white}"/><rect x="100" y="186" width="40" height="44" rx="6" fill="${C.pale}"/><path d="M118 230l14 52h22l-10-52z" fill="${C.pale}"/>` +
    `<rect x="248" y="124" width="16" height="162" rx="8" fill="${C.cool}"/>` +
    `<g stroke="${C.aqua}" stroke-width="5" stroke-linecap="round" fill="none"><path d="M290 170q14 36 0 72"/><path d="M314 152q24 54 0 108"/></g>` +
    shadow(470, 304, 100) +
    [[390, 250, 40, C.cool], [440, 220, 70, C.aqua], [490, 180, 110, C.growth], [540, 140, 150, C.growthDim]].map(([x, y, h, c]) => `<rect x="${x}" y="${y}" width="36" height="${h + 10}" rx="4" fill="${c}" transform="translate(0 ${300 - y - h - 10})"/>`).join('') +
    `<path d="M384 210l58-36 50-8 62-58" stroke="${C.sun}" stroke-width="5" fill="none" stroke-linecap="round"/><path d="M540 104l22-6-6 22z" fill="${C.sun}" stroke="${C.sun}" stroke-width="4" stroke-linejoin="round"/>`],

  professional: ['navy', () =>
    shadow(320, 304, 200) + `<rect x="120" y="246" width="400" height="14" rx="4" fill="${C.tanDark}"/><path d="M150 260v42M490 260v42" stroke="${C.tanDark}" stroke-width="10"/>` +
    `<rect x="240" y="110" width="170" height="110" rx="8" fill="${C.blue}"/><rect x="252" y="122" width="146" height="86" rx="3" fill="${C.pale}"/>` +
    `<g fill="${C.teal}"><rect x="266" y="166" width="20" height="30"/><rect x="296" y="150" width="20" height="46"/><rect x="326" y="136" width="20" height="60"/></g><circle cx="374" cy="160" r="16" fill="${C.growth}"/><path d="M374 160V144a16 16 0 0 1 16 16z" fill="${C.forest}"/>` +
    `<rect x="312" y="220" width="26" height="20" fill="${C.blue}"/><rect x="290" y="238" width="70" height="8" rx="3" fill="${C.blue}"/>` +
    `<rect x="150" y="196" width="66" height="50" rx="4" fill="${C.sun}"/><rect x="156" y="188" width="66" height="50" rx="4" fill="${C.tan}"/><rect x="162" y="180" width="30" height="12" rx="3" fill="${C.tan}"/>` +
    `<rect x="430" y="150" width="70" height="96" rx="6" fill="${C.white}"/><rect x="450" y="142" width="30" height="16" rx="4" fill="${C.grey}"/>` +
    `<g stroke="${C.teal}" stroke-width="4" stroke-linecap="round" fill="none"><path d="M442 180l6 6 10-12M442 206l6 6 10-12"/></g><path d="M468 182h22M468 208h22M442 230h48" stroke="${C.greyLight}" stroke-width="4" stroke-linecap="round"/>` +
    `<rect x="520" y="300" width="0" height="0"/>` +
    `<rect x="60" y="264" width="80" height="40" rx="6" fill="${C.teal}" transform="translate(0 -2)"/><path d="M86 262v-10h28v10" stroke="${C.teal}" stroke-width="6" fill="none"/><path d="M60 280h80" stroke="${C.blue}" stroke-width="3"/>`],

  technical_services: ['harbor', () =>
    shadow(320, 304, 180) +
    `<g transform="rotate(-4 320 200)"><rect x="160" y="96" width="320" height="200" rx="4" fill="${C.blue}"/>` +
    `<path d="M160 96h320v200H160z" fill="url(#g)"/>` +
    `<g stroke="${C.cyan}" stroke-width="3" fill="none"><path d="M200 130h160v120H200zM280 130v70h80M200 200h50M320 200v50"/><path d="M380 250v-70h70v70"/><path d="M250 200a30 30 0 0 1 30-30"/></g>` +
    `<path d="M200 270h160M200 264v12M360 264v12" stroke="${C.aqua}" stroke-width="2"/></g>` +
    `<g stroke="${C.pale}" stroke-width="6" stroke-linecap="round"><path d="M500 110l-40 150M500 110l40 150"/></g><circle cx="500" cy="106" r="10" fill="${C.sun}"/><path d="M536 250l10 28" stroke="${C.greyLight}" stroke-width="4"/>` +
    `<path d="M90 300V200l100 100z" fill="${C.growth}" opacity=".9"/><path d="M110 280v-40l40 40z" fill="url(#s)"/>` +
    `<rect x="470" y="282" width="120" height="18" rx="3" fill="${C.sun}"/><path d="M482 282v8M494 282v5M506 282v8M518 282v5M530 282v8M542 282v5M554 282v8M566 282v5M578 282v8" stroke="${C.tanDark}" stroke-width="2"/>`],

  health: ['teal', () =>
    `<path d="M40 160h120l20-40 24 80 22-60 14 20h360" stroke="${C.aqua}" stroke-width="4" fill="none" stroke-linejoin="round" opacity=".7"/>` +
    shadow(320, 304, 110) +
    `<path d="M320 86l100 36v62c0 64-46 100-100 116-54-16-100-52-100-116v-62z" fill="${C.white}"/>` +
    `<path d="M300 140h40v34h34v40h-34v34h-40v-34h-34v-40h34z" fill="${C.teal}"/>` +
    `<path d="M470 210c0-22 30-30 40-8 10-22 40-14 40 8 0 28-40 50-40 50s-40-22-40-50z" fill="${C.growth}"/>` +
    `<path d="M120 190v40a40 40 0 0 0 80 0v-40" stroke="${C.pale}" stroke-width="7" fill="none" stroke-linecap="round"/><path d="M160 270v20" stroke="${C.pale}" stroke-width="7"/><circle cx="160" cy="296" r="12" fill="${C.cool}"/><circle cx="120" cy="186" r="6" fill="${C.pale}"/><circle cx="200" cy="186" r="6" fill="${C.pale}"/>`],

  wellness: ['forest', () =>
    `<circle cx="320" cy="150" r="90" fill="${C.growth}" opacity=".12"/>` +
    `<g fill="${C.growth}"><path d="M320 120c26 30 26 76 0 106-26-30-26-76 0-106z"/></g>` +
    `<path d="M320 226c-10-40-46-66-84-64 4 40 40 66 84 64zM320 226c10-40 46-66 84-64-4 40-40 66-84 64z" fill="${C.growthDim}"/>` +
    `<path d="M320 226c-30-14-70-14-100 6 30 18 70 18 100-6zM320 226c30-14 70-14 100 6-30 18-70 18-100-6z" fill="#7FB565"/>` +
    shadow(160, 304, 60) + `<ellipse cx="160" cy="290" rx="56" ry="14" fill="${C.greyLight}"/><ellipse cx="160" cy="266" rx="42" ry="12" fill="${C.pale}"/><ellipse cx="160" cy="246" rx="28" ry="10" fill="${C.white}"/>` +
    shadow(480, 304, 80) + `<rect x="430" y="284" width="100" height="12" rx="6" fill="${C.greyLight}"/>` +
    `<rect x="414" y="266" width="20" height="48" rx="5" fill="${C.teal}"/><rect x="526" y="266" width="20" height="48" rx="5" fill="${C.teal}"/><rect x="400" y="274" width="14" height="32" rx="4" fill="${C.blue}"/><rect x="546" y="274" width="14" height="32" rx="4" fill="${C.blue}"/>`],

  arts: ['harbor', () =>
    `<path d="M240 40L180 300h280L400 40z" fill="${C.sun}" opacity=".12"/>` +
    `<rect x="60" y="30" width="520" height="30" fill="${C.teal}"/>` +
    `<path d="M60 60h110c-10 80 0 160 10 240H60z" fill="${C.teal}"/><path d="M580 60H470c10 80 0 160-10 240h120z" fill="${C.teal}"/>` +
    `<path d="M90 60v240M120 60v240M520 60v240M550 60v240" stroke="${C.blue}" stroke-width="3"/>` +
    `<rect x="150" y="296" width="340" height="20" fill="${C.tanDark}"/>` +
    `<path d="M250 170q34 -16 68 0v26c0 28-16 44-34 48-18-4-34-20-34-48z" fill="${C.white}"/><circle cx="270" cy="192" r="6" fill="${C.ink}"/><circle cx="298" cy="192" r="6" fill="${C.ink}"/><path d="M270 216q14 12 28 0" stroke="${C.ink}" stroke-width="4" fill="none"/>` +
    `<path d="M324 184q34 -16 68 0v26c0 28-16 44-34 48-18-4-34-20-34-48z" fill="${C.cool}"/><circle cx="344" cy="206" r="6" fill="${C.ink}"/><circle cx="372" cy="206" r="6" fill="${C.ink}"/><path d="M344 238q14-12 28 0" stroke="${C.ink}" stroke-width="4" fill="none"/>` +
    `<g fill="${C.aqua}"><circle cx="210" cy="140" r="8"/><circle cx="438" cy="120" r="8"/><circle cx="456" cy="112" r="8"/></g><path d="M218 140V108l14 6M446 120V92l18-6v26" stroke="${C.aqua}" stroke-width="4" fill="none"/>`,
    { noSkyline: true }],

  government: ['dawn', () =>
    `<path d="M470 300V90" stroke="${C.pale}" stroke-width="5"/><path d="M472 92h60l-14 18 14 18h-60z" fill="${C.cool}"/>` +
    shadow(310, 304, 170) +
    `<path d="M160 174L310 110 460 174z" fill="${C.white}"/><rect x="160" y="174" width="300" height="16" fill="${C.pale}"/>` +
    `<circle cx="310" cy="152" r="10" fill="${C.sun}"/>` +
    [184, 228, 272, 320, 364, 408].map(x => `<rect x="${x}" y="190" width="18" height="86" fill="${C.white}"/>`).join('') +
    `<rect x="170" y="190" width="280" height="86" fill="${C.pale}" opacity=".35"/>` +
    `<rect x="150" y="276" width="320" height="10" fill="${C.pale}"/><rect x="140" y="286" width="340" height="14" fill="${C.white}"/>` +
    [[100, 1], [540, 0.9], [580, 0.8]].map(([x, s]) => `<circle cx="${x}" cy="${300 - 52 * s}" r="${11 * s}" fill="${C.growth}"/><path d="M${x - 16 * s} 300a${16 * s} ${30 * s} 0 0 1 ${32 * s} 0z" fill="${C.growth}"/>`).join('')],

  pets: ['teal', () =>
    [[110, 120], [150, 90], [190, 116], [500, 96], [540, 70]].map(([x, y], k) => `<g fill="${C.aqua}" opacity="${0.35 + k * 0.08}"><ellipse cx="${x}" cy="${y + 8}" rx="11" ry="9"/><circle cx="${x - 12}" cy="${y - 6}" r="5"/><circle cx="${x - 4}" cy="${y - 12}" r="5"/><circle cx="${x + 5}" cy="${y - 12}" r="5"/><circle cx="${x + 13}" cy="${y - 6}" r="5"/></g>`).join('') +
    shadow(300, 304, 100) +
    `<path d="M230 160c-30 0-40 60-20 80l26-24zM370 160c30 0 40 60 20 80l-26-24z" fill="${C.tanDark}"/>` +
    `<ellipse cx="300" cy="196" rx="74" ry="66" fill="${C.tan}"/><ellipse cx="300" cy="228" rx="40" ry="30" fill="${C.white}"/>` +
    `<circle cx="274" cy="186" r="9" fill="${C.ink}"/><circle cx="326" cy="186" r="9" fill="${C.ink}"/><circle cx="277" cy="183" r="3" fill="${C.white}"/><circle cx="329" cy="183" r="3" fill="${C.white}"/>` +
    `<ellipse cx="300" cy="214" rx="14" ry="10" fill="${C.ink}"/><path d="M300 224v10M286 238q14 10 28 0" stroke="${C.ink}" stroke-width="4" fill="none" stroke-linecap="round"/>` +
    `<path d="M246 302c0-34 20-50 54-50s54 16 54 50z" fill="${C.tan}"/><path d="M300 266v36" stroke="${C.tanDark}" stroke-width="3"/><ellipse cx="270" cy="300" rx="16" ry="7" fill="${C.white}"/><ellipse cx="330" cy="300" rx="16" ry="7" fill="${C.white}"/>` +
    shadow(470, 304, 50) + `<path d="M420 270h100l-10 32h-80z" fill="${C.teal}"/><ellipse cx="470" cy="270" rx="50" ry="10" fill="${C.cool}"/><g fill="${C.tanDark}"><circle cx="452" cy="266" r="6"/><circle cx="470" cy="264" r="6"/><circle cx="488" cy="267" r="6"/></g>` +
    `<g transform="rotate(-20 140 280)"><rect x="110" y="272" width="60" height="14" rx="7" fill="${C.white}"/><circle cx="110" cy="272" r="9" fill="${C.white}"/><circle cx="110" cy="286" r="9" fill="${C.white}"/><circle cx="170" cy="272" r="9" fill="${C.white}"/><circle cx="170" cy="286" r="9" fill="${C.white}"/></g>`],

  crafts: ['navy', () =>
    shadow(320, 306, 190) +
    `<path d="M150 230l170-40 180 36-10 76H160z" fill="${C.cool}"/><path d="M170 250l150-32 160 30" stroke="${C.white}" stroke-width="3" stroke-dasharray="10 8" fill="none"/>` +
    `<path d="M150 230l170-40 180 36" stroke="${C.teal}" stroke-width="4" fill="none"/>` +
    `<rect x="230" y="120" width="70" height="14" rx="4" fill="${C.tan}"/><rect x="230" y="206" width="70" height="14" rx="4" fill="${C.tan}"/><rect x="240" y="134" width="50" height="72" fill="${C.growth}"/>` +
    `<path d="M240 146h50M240 162h50M240 178h50M240 194h50" stroke="${C.growthDim}" stroke-width="3"/>` +
    `<path d="M290 160C360 140 380 90 430 100" stroke="${C.growth}" stroke-width="3" fill="none"/>` +
    `<g transform="rotate(30 440 110)"><rect x="436" y="60" width="6" height="110" rx="3" fill="${C.greyLight}"/><ellipse cx="439" cy="70" rx="2" ry="6" fill="url(#s)"/></g>` +
    `<g transform="rotate(-30 430 230)"><path d="M424 230L410 150h10l14 80zM436 230l14-80h10l-14 80z" fill="${C.greyLight}"/><circle cx="420" cy="252" r="18" fill="none" stroke="${C.sun}" stroke-width="7"/><circle cx="450" cy="252" r="18" fill="none" stroke="${C.sun}" stroke-width="7"/></g>` +
    `<circle cx="180" cy="190" r="18" fill="${C.white}"/><g fill="${C.blue}"><circle cx="174" cy="184" r="3"/><circle cx="186" cy="184" r="3"/><circle cx="174" cy="196" r="3"/><circle cx="186" cy="196" r="3"/></g>`],

  automotive: ['harbor', () =>
    gear(520, 120, 30, C.teal, 9) +
    `<g transform="rotate(30 150 120)"><rect x="140" y="80" width="20" height="110" rx="8" fill="${C.pale}"/><path d="M128 84a22 22 0 1 1 44 0v10h-12v-16h-20v16h-12z" fill="${C.pale}"/></g>` +
    `<rect y="300" width="640" height="40" fill="#2D3B45"/>` +
    shadow(320, 302, 170) +
    `<path d="M160 280v-36c0-12 8-20 20-22l50-8 40-40h120l50 44 40 6c12 2 20 10 20 22v34z" fill="${C.teal}"/>` +
    `<path d="M276 186h50v40h-88zM340 186h46l40 40h-86z" fill="${C.aqua}"/>` +
    `<rect x="150" y="270" width="340" height="14" rx="6" fill="${C.blue}"/><rect x="470" y="236" width="20" height="10" rx="3" fill="${C.sun}"/><rect x="156" y="240" width="16" height="10" rx="3" fill="${C.white}"/>` +
    [230, 410].map(x => `<circle cx="${x}" cy="284" r="28" fill="${C.ink}"/><circle cx="${x}" cy="284" r="12" fill="${C.greyLight}"/>`).join('') +
    `<circle cx="80" cy="270" r="30" fill="${C.ink}"/><circle cx="80" cy="270" r="16" fill="none" stroke="${C.grey}" stroke-width="6"/><circle cx="80" cy="270" r="5" fill="${C.greyLight}"/>`],

  other: ['navy', () =>
    shadow(320, 306, 180) +
    [['build', 160, 150, C.teal], ['bolt', 250, 110, C.blue], ['brush', 340, 110, C.teal], ['leaf', 430, 150, C.blue],
      ['star', 205, 220, C.blue], ['heart', 295, 200, C.teal], ['code', 385, 200, C.blue], ['box', 475, 230, C.teal]]
      .map(([kind, x, y, c]) => `<rect x="${x - 34}" y="${y - 34}" width="68" height="68" rx="16" fill="${c}"/>` + glyph(kind, x, y)).join('') +
    `<rect x="190" y="250" width="260" height="52" rx="8" fill="${C.white}"/><rect x="190" y="250" width="260" height="14" rx="6" fill="${C.pale}"/><rect x="300" y="268" width="40" height="14" rx="4" fill="${C.teal}"/>`],
};

function glyph(kind, x, y) {
  const s = `stroke="${C.white}" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" fill="none"`;
  return {
    build: `<path d="M${x - 14} ${y + 14}l20-20m0 0a10 10 0 1 0 10-10l-6 6" ${s}/>`,
    bolt: `<path d="M${x + 4} ${y - 18}l-14 20h14l-6 18 16-22h-14z" fill="${C.sun}"/>`,
    brush: `<path d="M${x - 14} ${y + 16}c10 0 14-6 14-12l16-20" ${s}/>`,
    leaf: `<path d="M${x - 14} ${y + 14}c0-22 14-30 30-30 0 18-8 30-30 30zM${x - 14} ${y + 14}l14-14" fill="none" stroke="${C.growth}" stroke-width="5" stroke-linecap="round"/>`,
    star: `<path d="M${x} ${y - 18}l5 12 13 1-10 8 4 13-12-7-12 7 4-13-10-8 13-1z" fill="${C.sun}"/>`,
    heart: `<path d="M${x - 16} ${y - 4}c0-14 16-16 16-4 0-12 16-10 16 4 0 12-16 22-16 22s-16-10-16-22z" fill="${C.growth}"/>`,
    code: `<path d="M${x - 8} ${y - 12}l-12 12 12 12M${x + 8} ${y - 12}l12 12-12 12" ${s}/>`,
    box: `<path d="M${x - 16} ${y - 8}l16-8 16 8v18l-16 8-16-8zM${x - 16} ${y - 8}l16 8 16-8M${x} ${y}v18" ${s}/>`,
  }[kind];
}

// Tourism scene needs foreground items drawn after its sand ground.
const tourismFront = () =>

  `<path d="M150 312c6-60 0-120-30-170" stroke="#7A5A30" stroke-width="12" fill="none" stroke-linecap="round"/>` +
  `<g fill="${C.growthDim}"><path d="M120 142c-40-20-80-8-96 20 34-14 66-14 96-20z"/><path d="M120 142c30-34 74-38 100-14-36 0-66 6-100 14z"/><path d="M120 142c-14-36-50-56-84-50 34 14 60 30 84 50z"/><path d="M120 142c40 0 70 26 74 56-24-26-48-40-74-56z"/><path d="M120 142c-30 6-56 34-56 66 18-30 34-46 56-66z"/></g>` +
  shadow(470, 330, 50) + `<rect x="430" y="276" width="80" height="56" rx="8" fill="${C.teal}"/><path d="M454 276v-14h32v14" stroke="${C.blue}" stroke-width="6" fill="none"/><path d="M430 296h80" stroke="${C.cool}" stroke-width="4"/>` +
  `<path d="M300 330a50 50 0 0 1 100 0z" fill="${C.cool}"/><path d="M300 330a50 50 0 0 1 32-46v46zM368 284a50 50 0 0 1 32 46h-32z" fill="${C.white}"/><path d="M350 330v-60" stroke="${C.tanDark}" stroke-width="4"/>`;

const LOOKS = {
  agriculture: ['dawn', C.sun], household: ['dawn', C.growth], repair: ['harbor'], retail: ['aqua'],
  construction: ['dusk', C.sun], education: ['forest', C.growth], technology: ['harbor', C.aqua],
  creative: ['aqua', C.growth], writing: ['dusk'], marketing: ['teal', C.sun], health: ['aqua', C.growth],
  wellness: ['forest', C.growth], arts: ['harbor', C.sun], pets: ['teal', C.sun], crafts: ['dusk', C.growth],
  other: ['navy', C.growth],
};

fs.mkdirSync(out, { recursive: true });
const keys = Object.keys(scenes);
keys.forEach((key, i) => {
  const [sky, draw, opts = {}] = scenes[key];
  const look = LOOKS[key] || [];
  let svg = cover(i + 1, look[0] || sky, draw(), { glow: look[1], ...opts });
  if (key === 'tourism') svg = svg.replace('</svg>', tourismFront() + '</svg>');
  fs.writeFileSync(path.join(out, key + '.svg'), svg);
});
console.log(keys.length + ' covers written');
