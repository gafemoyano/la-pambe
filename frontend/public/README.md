# Public Assets Directory

Place static assets here. Files in this directory are served at the root URL.

## Required Assets

Before deploying to production, add these files:

### Essential

- **favicon.svg** - Site favicon (icon shown in browser tabs)
  - Format: SVG
  - Recommended: Simple "LP" logo or boxing glove icon
  - Colors: Use pambele-gold (#D4A853) or pambele-black (#1A1A1A)

- **hero-bg.jpg** - Homepage hero background image
  - Format: JPG
  - Size: 1920x1080px minimum (can be larger for retina)
  - Content: Band performing on stage or professional band photo
  - Treatment: High-contrast, slightly grainy, dramatic lighting
  - File size: Optimize to < 500KB

- **og-image.jpg** - Social media sharing image
  - Format: JPG
  - Size: 1200x630px (Facebook/Twitter recommended)
  - Content: Band logo + tagline "Salsa Brava desde Bogotá"
  - Style: Match La Pambelé brand aesthetic (gold, black, red)
  - File size: < 300KB

### Optional (Recommended)

- **robots.txt** - SEO crawling instructions
- **sitemap.xml** - Generated sitemap for SEO
- **grain.png** - Noise texture for grain overlay (if not using SVG)

## Example favicon.svg

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
  <rect fill="#1A1A1A" width="100" height="100"/>
  <text x="50" y="70" font-family="sans-serif" font-size="60" font-weight="bold" text-anchor="middle" fill="#D4A853">
    LP
  </text>
</svg>
```

## Image Sources

For production, use:
- Band photos from recent concerts or photoshoots
- Professional artwork by Mateo Rivano (album artist)
- High-resolution scans of album covers

## Note

Astro copies all files from `public/` directly to the output `dist/` folder at build time.
Files are accessible at the root: `/favicon.svg`, `/hero-bg.jpg`, etc.
