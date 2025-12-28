# La Pambelé - Frontend

Astro-based frontend for La Pambelé website. Fast, static-generated site consuming headless WordPress API.

## Tech Stack

- **Astro 4.16** - Static site generator
- **TypeScript** - Type safety
- **Tailwind CSS** - Styling
- **WordPress REST API** - Content backend
- **WooCommerce REST API** - Products

## Quick Start

### Prerequisites

- Node.js 18+ and npm
- Backend WordPress running (see `../backend/README.md`)

### Installation

```bash
cd frontend

# Install dependencies
npm install

# Copy environment template
cp .env.example .env

# Edit .env with your WordPress API URL
nano .env
```

### Development

```bash
# Start dev server
npm run dev

# Open http://localhost:4321
```

### Build for Production

```bash
# Type-check and build
npm run build

# Preview production build
npm run preview
```

## Environment Variables

Create `.env` file:

```env
# WordPress API endpoint
PUBLIC_WP_API_URL=http://localhost/wp-json

# Site URL (for meta tags)
PUBLIC_SITE_URL=http://localhost:4321

# WooCommerce API keys (optional, for server-side requests)
WOO_CONSUMER_KEY=ck_your_key
WOO_CONSUMER_SECRET=cs_your_secret
```

**Production:**
```env
PUBLIC_WP_API_URL=https://api.lapambele.com/wp-json
PUBLIC_SITE_URL=https://lapambele.com
```

## Project Structure

```
frontend/
├── public/                 # Static assets
│   ├── favicon.svg
│   ├── hero-bg.jpg        # Hero background image
│   └── og-image.jpg       # Social sharing image
├── src/
│   ├── components/        # Reusable components
│   │   ├── Header.astro
│   │   ├── Footer.astro
│   │   ├── Hero.astro
│   │   ├── GrainOverlay.astro
│   │   ├── SectionTitle.astro
│   │   ├── ToqueCard.astro
│   │   ├── ToqueList.astro
│   │   ├── AgotadoBadge.astro
│   │   ├── ProductCard.astro
│   │   ├── ProductGrid.astro
│   │   └── SpotifyEmbed.astro
│   ├── layouts/           # Page layouts
│   │   └── BaseLayout.astro
│   ├── lib/               # Utilities
│   │   └── api.ts         # WordPress/WooCommerce API client
│   ├── pages/             # Routes (file-based routing)
│   │   ├── index.astro    # Homepage
│   │   ├── toques/
│   │   │   └── index.astro
│   │   ├── tienda/
│   │   │   ├── index.astro
│   │   │   └── [slug].astro
│   │   ├── nosotros.astro
│   │   └── contacto.astro
│   └── types/             # TypeScript types
│       └── index.ts
├── astro.config.mjs       # Astro config
├── tailwind.config.mjs    # Tailwind config
├── tsconfig.json          # TypeScript config
└── package.json
```

## Pages

| Route | Description |
|-------|-------------|
| `/` | Homepage with hero, upcoming toques, about, music, featured merch |
| `/toques` | All concerts (upcoming and past) |
| `/tienda` | Online store (WooCommerce products) |
| `/tienda/[slug]` | Individual product page |
| `/nosotros` | About the band (history, discography, members) |
| `/contacto` | Contact information and booking |

## Design System

### Color Palette

Defined in `tailwind.config.mjs`:

```js
colors: {
  'pambele-black': '#1A1A1A',   // Deep black
  'pambele-gold': '#D4A853',    // Warm gold
  'pambele-red': '#C41E3A',     // Boxing red
  'pambele-cream': '#F5F0E6',   // Vintage cream
  'pambele-gray': '#2C2C2C',    // Soft black
}
```

### Typography

Fonts loaded via Google Fonts in `BaseLayout.astro`:

- **Display**: Anton (hero titles)
- **Heading**: Bebas Neue (section titles, buttons)
- **Body**: Inter (text content)
- **Accent**: Lora (serif accents)

Usage:
```html
<h1 class="font-display">LA PAMBELÉ</h1>
<h2 class="font-heading">Próximos Toques</h2>
<p class="font-body">Body text here</p>
```

### Components

#### Header
Sticky navigation with mobile menu. Auto-highlights current page.

#### Footer
Social links, quick navigation, contact info.

#### Hero
Full-screen hero with background image, title, subtitle, CTA.

#### GrainOverlay
Subtle animated film grain for vintage aesthetic. Applied globally.

#### ToqueCard
Display single concert with date, venue, price, ticket link.

#### ProductCard
WooCommerce product with image, price, stock status.

#### SectionTitle
Consistent section headers with decorative line.

## API Integration

### WordPress API Client

Located in `src/lib/api.ts`:

```typescript
import { getToques, getProximosToques, getProducts } from '@/lib/api';

// Get upcoming toques
const toques = await getProximosToques(4);

// Get all products
const products = await getProducts();
```

**Available functions:**
- `getToques(options)` - Get all toques with filters
- `getProximosToques(limit)` - Get upcoming shows
- `getPasadosToques(limit)` - Get past shows
- `getToque(slug)` - Get single toque by slug
- `getProducts(options)` - Get all products
- `getFeaturedProducts(limit)` - Get featured products
- `getProduct(slug)` - Get single product
- `getPage(slug)` - Get WordPress page

**Utility functions:**
- `formatDate(date, time)` - Format date to Spanish locale
- `isPast(date)` - Check if date is in past
- `formatPrice(price)` - Format price as Colombian Peso

### Type Safety

All API responses are strongly typed:

```typescript
import type { Toque, Product, Page } from '@/types';
```

## Static Site Generation

Astro builds all pages at build time:

```bash
npm run build
# → dist/ folder ready to deploy
```

**Dynamic routes** (like `/tienda/[slug]`) use `getStaticPaths`:

```typescript
export const getStaticPaths = async () => {
  const products = await getProducts();
  return products.map(product => ({
    params: { slug: product.slug },
    props: { product }
  }));
};
```

## Deployment

### Option 1: Cloudflare Pages (Recommended)

```bash
# Build
npm run build

# Deploy to Cloudflare Pages
npx wrangler pages deploy dist
```

Set environment variables in Cloudflare dashboard:
- `PUBLIC_WP_API_URL=https://api.lapambele.com/wp-json`
- `PUBLIC_SITE_URL=https://lapambele.com`

### Option 2: VPS (Nginx/Caddy)

```bash
# Build locally or in CI
npm run build

# Copy dist/ to server
rsync -avz dist/ user@server:/var/www/lapambele/

# Nginx config (example)
server {
  listen 80;
  server_name lapambele.com;
  root /var/www/lapambele;
  index index.html;

  location / {
    try_files $uri $uri/ /index.html;
  }
}
```

### Option 3: Netlify / Vercel

Both support Astro out of the box:
1. Connect Git repo
2. Set build command: `npm run build`
3. Set publish directory: `dist`
4. Add environment variables

## Assets Needed

Before launch, add these to `public/`:

- [ ] `favicon.svg` - Site icon
- [ ] `hero-bg.jpg` - Homepage hero background (high-res band photo)
- [ ] `og-image.jpg` - Social sharing image (1200x630px)

**Recommended:**
- Hero image: High-contrast B&W band photo, grainy treatment
- OG image: Band logo + "Salsa Brava desde Bogotá"

## Content Management

All content is managed via WordPress admin:

### Adding a Toque (Concert)

1. Go to **Toques → Agregar Toque** in WordPress admin
2. Fill in fecha, lugar, ciudad, precio, link boletas
3. Publish
4. Rebuild frontend: `npm run build`

### Adding Products

1. Manage via **WooCommerce → Products** in WordPress
2. Add images, price, description
3. Mark as "Featured" to show on homepage
4. Rebuild frontend

### Editing Pages

Static content (About, Contact) is hardcoded in `.astro` files.

For dynamic content, use WordPress Pages:
```typescript
const page = await getPage('about');
```

## Development Tips

### Hot Reload

Astro dev server has instant HMR. Save a file, see changes immediately.

### Type Checking

```bash
# Check types
npm run astro check
```

### Debugging API

```bash
# Test WordPress API
curl http://localhost/wp-json/wp/v2/toques?proximos=true

# Test WooCommerce API
curl http://localhost/wp-json/wc/v3/products
```

### Component Development

Create new components in `src/components/`:

```astro
---
// src/components/MyComponent.astro
interface Props {
  title: string;
}

const { title } = Astro.props;
---

<div class="my-component">
  <h2 class="font-heading">{title}</h2>
  <slot />
</div>
```

## Performance

Astro generates **zero JavaScript by default** except for interactive components.

**Current bundle:**
- HTML + CSS only for static pages
- Minimal JS for mobile menu toggle
- Lazy-loaded images

**Lighthouse scores (target):**
- Performance: 95+
- Accessibility: 100
- Best Practices: 100
- SEO: 100

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Mobile responsive (tested iOS Safari, Chrome Android)

## Troubleshooting

### API not connecting

Check `.env` file has correct `PUBLIC_WP_API_URL`.

Test WordPress API:
```bash
curl http://localhost/wp-json/wp/v2/toques
```

### Build fails

```bash
# Clear cache
rm -rf .astro dist node_modules
npm install
npm run build
```

### Images not loading

Check WordPress uploads are accessible:
```
http://localhost/wp-content/uploads/2024/...
```

Ensure CORS headers are set in Caddyfile (backend).

## License

Proprietary - La Pambelé © 2024

---

## Next Steps

1. Install dependencies: `npm install`
2. Configure `.env` with backend URL
3. Start dev server: `npm run dev`
4. Add images to `public/`
5. Test all pages locally
6. Build for production: `npm run build`
7. Deploy to Cloudflare Pages / hosting
