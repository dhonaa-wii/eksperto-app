# EKSPERTO Official Design System

> Canonical UI reference for the entire EKSPERTO application. This document records the approved Google Stitch design as retrieved on 2026-11-24. It is a specification, not a redesign brief. New screens must preserve this visual language and must not replace it with generic dashboard styling.

## 1. Source of Truth

- **Stitch project:** `EKSPERTO Job Seeker Dashboard`
- **Project ID:** `174507556713355762`
- **Approved screen:** `EKSPERTO Job Seeker Dashboard`
- **Screen ID:** `ffc2645938c74f58be1d4bedb938da60`
- **Screen type:** Desktop design
- **Generated canvas:** 2560 × 5476 px
- **Source inspected:** actual Stitch PNG screenshot, generated HTML/Tailwind configuration, inline SVG illustration, Google Fonts, Material Symbols, and linked raster assets
- **Canonical status:** this exact screen is the project thumbnail and exact-name dashboard reference. The separate “Professional,” “Semi-Realistic,” “Modern Modular,” and “Philippine Skills Grid” screens are alternates and are not the authority for implementation.

When this document and an alternate concept differ, follow the approved screen above. Preserve its information architecture, visual hierarchy, colors, geometry, imagery, and Philippine nature-and-infrastructure identity.

## 2. Brand Identity and Visual Theme

EKSPERTO is a **Philippine skills-grid and verified-work platform**. Its visual identity combines:

- institutional trust from deep maritime navy and structured public-service data;
- technical intelligence from cyan telemetry, circuit-grid motifs, verification nodes, and connected-system iconography;
- skilled-trade dignity through strong editorial headings, credential visibility, transparent rates, and professional worker photography;
- Central Luzon locality through Pampanga and barangay references, regional hiring hubs, LGU/TESDA/DOLE signals, and Philippine peso pricing;
- sustainable development through layered green mountains, renewable-energy infrastructure, wind turbines, solar installations, modern buildings, broadband, electrical systems, and agricultural technology.

The atmosphere is authoritative, optimistic, locally grounded, and technologically capable. It is neither playful nor sterile. Dense operational information is softened by pale blue surfaces, rounded containers, strong whitespace, and environmental illustration.

### Non-negotiable visual motifs

1. Preserve the nature-to-industry continuum: green mountain ridges in the foreground, modern city/infrastructure forms in the middle distance, and technical telemetry in the sky.
2. Preserve the deep blue, teal/cyan, and mountain-green relationship. Green is a meaningful success, sustainability, and landscape color—not a decorative replacement for the blue system.
3. Preserve visibly Filipino context: regional hubs, barangays, skilled trades, public credentials, fair-labor protection, and peso-denominated rates.
4. Use real, work-relevant imagery: Filipino specialists, renewable power, industrial electrical systems, construction, agriculture, communications, and municipal infrastructure.
5. Avoid generic glassmorphism, purple gradients, neon cyberpunk styling, oversized floating blobs, arbitrary gradients, or anonymous stock-SaaS compositions.

## 3. Exact Color Palette

The approved HTML defines the following semantic palette. Hex values are authoritative.

### Core brand and content colors

| Token | Hex | Role |
|---|---:|---|
| Primary / Deep Ocean Navy | `#003553` | Primary buttons, major headings, active filters, strong structural emphasis |
| Primary Container / Regional Blue | `#164C70` | Active navigation, secondary dark controls, skyline depth |
| Inverse Surface / Night Harbor | `#153348` | Sidebar and dark floating panels |
| On Background / Ink Navy | `#001E30` | Default high-contrast text |
| On Primary Fixed / Midnight Ink | `#001D31` | Dark text on pale blue fixed surfaces |
| Secondary / Technology Teal | `#006874` | Interactive accents, links, progress, location and technology signals |
| Secondary Container / Electric Aqua | `#7DEDFE` | Bright selected/status surfaces |
| Secondary Fixed / Signal Cyan | `#96F0FF` | High-visibility technical signal accents |
| Secondary Fixed Dim / Cool Cyan | `#65D6E7` | Telemetry lines, dark-surface labels, active system indicators |
| Tertiary / Deep Mountain Green | `#113A00` | Deep environmental and success tone |
| Tertiary Container / Forest Green | `#265211` | Success text and darker landscape layers |
| Tertiary Fixed / Fresh Growth | `#BCF19E` | Match, verified, completion, and positive-status chips |
| Tertiary Fixed Dim | `#A1D585` | Supporting success and environmental tint |
| Error / Alert Red | `#BA1A1A` | Urgent deployment, errors, destructive or exceptional status |
| Amber rating accent | Tailwind `amber-500` | Review stars only; do not promote to a primary brand color |

### Surfaces and outlines

| Token | Hex | Role |
|---|---:|---|
| Background / Surface | `#F6F9FF` | Main application canvas |
| Surface Bright | `#F6F9FF` | Bright continuous page regions |
| Surface Container Lowest | `#FFFFFF` | Cards, top utility bar, tables, primary content panels |
| Surface Container Low | `#ECF4FF` | Search field, insight boxes, quiet icon actions |
| Surface Container | `#E1F0FF` | Chips, filters, icon wells, selected light elements |
| Surface Container High | `#D6EBFF` | Stronger selected or informational fills |
| Surface Container Highest / Variant | `#CBE6FF` | Highest pale-blue emphasis and borders |
| Surface Dim | `#C0DEF8` | Muted blue layer |
| On Surface Variant | `#41474E` | Secondary copy, metadata, descriptions |
| Outline | `#72787F` | Strong neutral strokes when a visible boundary is required |
| Outline Variant | `#C1C7CF` | Quiet separators and low-emphasis boundaries |

### Paired accessibility colors

| Background | Foreground |
|---|---|
| `#003553` primary | `#FFFFFF` on-primary |
| `#164C70` primary container | `#8EBCE6` on-primary-container for subdued text; white for prominent labels |
| `#006874` secondary | `#FFFFFF` on-secondary |
| `#7DEDFE` secondary container | `#006B77` on-secondary-container |
| `#96F0FF` secondary fixed | `#001F24` on-secondary-fixed |
| `#113A00` tertiary | `#FFFFFF` on-tertiary |
| `#265211` tertiary container | `#92C577` on-tertiary-container |
| `#BCF19E` tertiary fixed | `#072100` on-tertiary-fixed |
| `#BA1A1A` error | `#FFFFFF` on-error |
| `#FFDAD6` error container | `#93000A` on-error-container |

### Hero illustration colors

- Sky gradient: `#002B44` → `#003553` → `#0D3F62`.
- Front mountain gradient: `#54833D` at 85% opacity → `#285C36` at 95% opacity.
- Rear mountain gradient: `#3D6C29` at 90% opacity → `#113A00` at 95% opacity.
- Modern skyline: `#287EAF` at 35% opacity → `#164C70` at 80% opacity.
- Circuit nodes and grid: `#7DEDFE` at 12–25% opacity.
- Telemetry links: `#65D6E7` at 35% opacity, thin dashed strokes.

Do not flatten the hero into a single blue rectangle or replace the environmental greens with generic teal.

## 4. Typography

The approved source loads **Plus Jakarta Sans** and **Inter** from Google Fonts, plus **Material Symbols Outlined** for icons.

### Family rules

- **Plus Jakarta Sans:** display text, page and section headings, card titles, worker names, and high-authority numeric summaries. Its geometric warmth carries the brand voice.
- **Inter:** body copy, controls, labels, navigation, table content, metadata, rates, and compact operational text.
- **Material Symbols Outlined:** functional icons. Use the outlined family by default; filled state is reserved for selected/rating/status moments.

### Type scale

| Style | Family | Size / line height | Weight | Tracking | Use |
|---|---|---:|---:|---:|---|
| Display large | Plus Jakarta Sans | 48 / 56 px | 700 | `-0.02em` | Desktop hero |
| Display small | Plus Jakarta Sans | 36 / 44 px | 700 | `-0.02em` | Large metrics and reduced hero |
| Headline large | Plus Jakarta Sans | 32 / 40 px | 600 | `-0.01em` | Major page sections |
| Headline large mobile | Plus Jakarta Sans | 26 / 34 px | 600 | `-0.01em` | Narrow-screen hero |
| Headline medium | Plus Jakarta Sans | 24 / 32 px | 600 | normal | Section headings |
| Headline small | Plus Jakarta Sans | 20 / 28 px | 600 | normal | Job and widget titles |
| Title medium | Plus Jakarta Sans | 18 / 26 px | 600 | normal | Card titles |
| Body large | Inter | 16 / 24 px | 400 | normal | Hero support and prominent prose |
| Body medium | Inter | 14 / 20 px | 400 | normal | Default UI copy |
| Body small | Inter | 12 / 18 px | 400 | normal | Metadata and supporting detail |
| Label large | Inter | 14 / 20 px | 600 | `0.01em` | Primary controls |
| Label medium | Inter | 12 / 16 px | 500 | `0.02em` | Links, compact controls |
| Label small | Inter | 11 / 14 px | 600 | `0.03em` | Chips, badges, uppercase metadata |
| Currency large | Inter | 24 / 32 px | 700 | normal | Job compensation |
| Currency medium | Inter | 16 / 22 px | 600 | normal | Tables and compact rates |

Use tabular numerals for peso values, ratings, percentages, and aligned data. The screenshot renderer gives some headings an editorial serif appearance; implementation must follow the generated source tokens—Plus Jakarta Sans—unless a separately approved brand font asset is supplied. Do not introduce an unapproved serif dependency.

## 5. Spacing, Alignment, and Grid

The system uses a 4 px base with an 8 px visual rhythm:

- `space-xs`: 4 px
- `space-sm`: 8 px
- `space-md`: 16 px
- `space-lg`: 24 px
- `space-xl`: 32 px
- standard gutter: 16 px
- desktop gutter: 24 px
- page margin: 16 px mobile, 32 px tablet, 48 px desktop

### Desktop shell

- Fixed left sidebar: **288 px** (`w-72`), full viewport height.
- Fixed top utility bar: **64 px**, positioned from the sidebar edge to the right viewport edge.
- Main canvas begins below the 64 px header and to the right of the sidebar.
- Content is centered at a maximum width of **1280 px** (`max-w-7xl`).
- The core dashboard uses an asymmetric **68% / 32%** split with a 24 px gap.
- Summary metrics use four equal columns at large widths.
- Section groups are separated by 32 px; card stacks by 16 px; inner card padding is 16–24 px.

Alignment is disciplined and left-led. Rates align to the right edge of job cards. Icons, labels, chips, and metadata sit on shared baselines. Avoid arbitrary offsets or centered marketing-page layouts inside the operational dashboard.

## 6. Navigation

### Primary navigation

The approved desktop design uses a **fixed vertical primary navigation**, not a generic horizontal marketing nav. It includes:

- brand block with EKSPERTO name and “Philippine Skills Grid” descriptor;
- Job Seeker / Employer pill switcher;
- icon-and-label destinations in a single vertical list;
- active item on `#164C70` with white text, a subtle shadow, and 12 px corners;
- inactive items in pale blue text on `#153348`, gaining the active blue on hover;
- bottom TESDA integration/version status block.

### Horizontal utility bar

The 64 px top bar provides the horizontal navigation layer:

- large rounded search field for jobs, skills, or barangay;
- location chip with map-pin icon and underlined “Change” action (shown only at extra-large widths);
- chat and notification icon buttons;
- divider;
- user avatar, verified indicator, name, and availability status.

Keep the utility bar white with a quiet lower border/shadow. Do not turn it into a second full menu or relocate primary destinations into it without a responsive requirement.

## 7. Hero and Environmental Illustration

The hero is a panoramic dark-blue regional scene, not a conventional photo banner. Its inline SVG combines:

- a navy atmospheric gradient;
- a fine circuit grid and node pattern across the sky;
- dashed cyan constellation/telemetry links;
- translucent modern building silhouettes;
- layered green mountain ridges;
- renewable-energy infrastructure, including wind turbines;
- content layered above the illustration with strong contrast.

Hero content includes a regional/season status pill, the “Your Skills. Your Future.” headline, explanatory copy, two CTAs, a live local-job signal, and an extra-large-screen verification card. The verification card is a dark translucent panel with backdrop blur, rounded 16 px corners, credential status, progress, and a technical node icon.

Preserve all three identity layers—nature, built infrastructure, and technology. Any future hero illustration should feel like the same Central Luzon ecosystem rather than a decorative landscape pasted behind a SaaS header.

## 8. Components

### Buttons

- Standard radius: **12 px**.
- Primary action: `#003553` with white text; compact shadow; hover may move toward `#164C70`.
- Hero action: `#006874` with white text; hover uses `#7DEDFE` with `#006B77` text.
- Secondary dark action: translucent/solid `#164C70` with white text and cyan icon.
- Quiet icon action: 40 × 40 px, `#ECF4FF` background, `#41474E` icon; hover to `#E1F0FF`.
- Label typography: Inter 12–14 px, weight 500–600.
- Icons may translate by a few pixels on hover, but motion stays restrained and functional.

### Inputs and search

- Search field: pale blue `#ECF4FF`, quiet border in the surface-container family, 12 px corners.
- Left-leading search icon; text and placeholder remain high enough contrast for long use.
- Focus: remove browser-default ring and emphasize with the technology teal `#006874` border.
- Form fields elsewhere should inherit the same pale/white layering, 12 px geometry, 16 px horizontal padding, and clear label hierarchy.

### Cards and panels

- Background: primarily `#FFFFFF`.
- Radius: **16 px** for cards and large panels; 12 px for controls and icon wells; full pill for statuses/filters.
- Default elevation: very soft `shadow-sm`, visually close to `0 1px 8px rgba(0,0,0,0.04)`.
- Hover elevation: `shadow-md`; do not use heavy floating-card shadows.
- Borders are sparse. Separation comes from white cards against `#F6F9FF`, pale blue fills, and occasional quiet rules.

### Summary metric cards

Four-column desktop grid, collapsing to two then one. Each card pairs uppercase compact labeling, a large 36 px metric, a contextual trend/status line, and a 48 px tinted icon well. Icon wells vary semantically across teal, blue, and green while staying within the approved palette.

### Job listings

Job cards are large white 16 px-radius containers with:

- 48 px initials/logo tile;
- 20 px semibold job title;
- match badge adjacent to the title;
- employer, location, distance, and work arrangement metadata;
- right-aligned bold compensation using currency typography;
- a pale-blue match-reason panel with a technical/insight icon;
- skill tags in compact pale-blue rounded rectangles;
- bookmark, share, and dark primary “View Job” actions.

Match badges use fresh green for the strongest match, cyan for high matches, and pale blue for lower-priority informational states. Urgent contract metadata may use the approved alert red. Do not convert job cards into image-heavy marketplace tiles.

### Filters, chips, and statuses

- Active filter: deep navy fill with white text.
- Inactive filter: `#E1F0FF` with dark text; slightly darker pale blue on hover.
- Verification/success: `#BCF19E` with `#072100` text.
- Informational: cyan or surface-blue fills with semantic dark foregrounds.
- Shape: full pill for filters and statuses; 8 px corners for skill tags.
- Compact typography and no decorative gradients.

### Profile and credential widgets

The “Technician Passport” is a white card containing a real worker portrait, verified credentials, 88% profile progress, skill chips, and a full-width navy action. Verification is structural, not ornamental: use clear check icons, readable credential names, and consistent progress styling.

### Tables

Tables sit in a white 16 px-radius clipped container. The header is pale blue, uppercase/compact, and left aligned. Rows have generous 16 px cell padding and subtle pale-blue separators. Currency is bold and aligned; status is a semantic pill; narrow layouts must scroll horizontally rather than crush content.

## 9. Icons and Images

### Icon system

- Use Material Symbols Outlined for navigation and actions.
- Typical sizes: 14–16 px inline, 18–24 px controls, 24–28 px navigation/emphasis.
- Use filled variants only for ratings or explicit selected/status feedback.
- Icons must remain semantically recognizable: location, verification, work history, portfolio, safety, infrastructure, agriculture, networking, and skilled trades.

### Retrieved raster asset roles

The approved HTML references five raster assets:

1. Display EKSPERTO as plain text. Pair the “Continue with Google” label with the multicolor Google G.
2. Small signed-in user avatar.
3. Filipino electrical engineer portrait in clean safety gear against renewable-power infrastructure.
4. Municipal rooftop solar installation.
5. Industrial three-phase electrical panel overhaul.

Images use `object-cover`; avatars are circular, while project and profile images use 12–16 px corners. Preserve professional authenticity, Philippine representation, safety equipment, daylight clarity, and visible infrastructure. Avoid synthetic-looking corporate portraits, abstract AI art, or unrelated lifestyle imagery.

## 10. Borders, Shadows, and Corner Radii

### Radius scale

- Base: 4 px
- Large: 8 px
- Extra large / standard control: 12 px
- Cards: 16 px (`rounded-2xl` in the generated source)
- Pills and avatars: 9999 px / circular

### Depth rules

- Utility shell: `0 1px 8px rgba(0,0,0,0.04)`.
- Resting cards: soft small shadow only.
- Hover: one elevation step to medium shadow.
- Hero verification overlay: stronger but diffused shadow with restrained backdrop blur.
- Never use thick black outlines, hard offset shadows, or excessive nested elevation.

## 11. Responsive Layout

The source includes responsive behavior at small, large, and extra-large breakpoints:

- Base/narrow: single-column metric cards and content stacks; job card header/actions stack vertically; tables scroll horizontally; filter chips scroll horizontally.
- Small (`sm`): metric cards become two columns; sector cards become three columns; job header and action rows become horizontal when space permits.
- Large (`lg`): hero expands to 48 px display typography and 64 px vertical padding; metric cards become four columns; the core dashboard becomes the 68/32 two-column layout; card padding increases to 24 px.
- Extra large (`xl`): location chip and hero verification node appear.

The generated desktop shell fixes a 288 px sidebar and offsets the top bar accordingly. For production adaptation below desktop, preserve the same destinations and hierarchy in an accessible drawer or compact navigation pattern; do not merely squeeze the fixed sidebar over content. This is a responsive translation rule, not permission to redesign the navigation.

## 12. Component Styling Principles

1. **Hierarchy through tone, not decoration.** Use navy, white, and pale-blue surfaces before adding borders or shadows.
2. **Verification is visible.** Credentials, LGU/TESDA relationships, fair-labor protection, profile readiness, and status should remain prominent.
3. **Data stays readable.** Preserve aligned rates, concise metadata, semantic chips, and restrained icon use.
4. **Locality is functional.** Barangay, city, distance, hub, and regional information are interaction-relevant content, not flavor text.
5. **Nature and infrastructure remain connected.** Environmental imagery must coexist with buildings, grids, renewable energy, tools, and communications technology.
6. **Corners are consistently soft.** Use the documented 8/12/16 px tiers; do not mix arbitrary radii.
7. **Motion is subtle.** Limit animation to status pulse, soft hover elevation, color transition, or small directional icon movement.
8. **Accessibility is mandatory.** Maintain semantic foreground/background pairs, visible focus treatment, keyboard-accessible controls, meaningful image alternatives, and non-color status cues.

## 13. Implementation Guardrails

- Do not redesign the approved interface or reinterpret it as a generic admin template.
- Do not replace the environmental hero with a generic gradient, office photo, or abstract blob.
- Do not discard the fixed desktop shell, asymmetric information layout, or verification-led hierarchy.
- Do not invent unapproved brand colors, fonts, icon families, illustration styles, or exaggerated effects.
- Do not use placeholder content that erases the Philippine labor, skills, barangay, LGU, TESDA, DOLE, renewable-energy, industrial, and technology context.
- Reuse the semantic tokens in this document across all EKSPERTO roles and modules. New components should look native to this screen before they look novel.
- When exact behavior is not shown, extend the nearest documented component pattern instead of introducing a new visual language.
