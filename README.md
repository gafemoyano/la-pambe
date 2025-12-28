# La Pambelé - Website

Official website for **La Pambelé**, a Bogotá-based salsa dura orchestra.

**Architecture:** Headless WordPress + WooCommerce (backend API) + Astro (frontend)

---

## Project Overview

This is a full-stack web application featuring:

- **Landing page** showcasing the band's identity
- **Gigs/shows listing** (próximos toques)
- **Merch store** with Colombian payment support (Wompi)
- **Content management** via WordPress
- **Fast, static frontend** built with Astro

## Technology Stack

### Backend
- **WordPress** (headless CMS)
- **WooCommerce** (e-commerce)
- **Custom Plugin** (pambele-gigs for concerts)
- **MariaDB 11** (database)
- **Redis** (object caching)
- **Caddy** (reverse proxy + automatic HTTPS)
- **Docker** (containerization)

### Frontend
- **Astro 4.16** (static site generator)
- **TypeScript** (type safety)
- **Tailwind CSS** (styling)
- **WordPress REST API** (content)
- **WooCommerce REST API** (products)

## Monorepo Structure

```
la-pambe/
├── research/                 # Phase 0: Brand research
│   └── instagram-analysis.md
├── backend/                  # Phase 1-2: WordPress backend
│   ├── docker-compose.yml
│   ├── Caddyfile
│   ├── .env.example
│   ├── plugins/
│   │   └── pambele-gigs/    # Custom gigs plugin
│   └── README.md
├── frontend/                 # Phase 3: Astro frontend
│   ├── src/
│   │   ├── components/
│   │   ├── layouts/
│   │   ├── pages/
│   │   ├── lib/
│   │   └── types/
│   ├── public/
│   ├── package.json
│   └── README.md
├── scripts/                  # Phase 4: Deployment scripts
│   └── (to be added)
└── README.md                 # This file
```

## Quick Start

### 1. Backend (WordPress)

```bash
cd backend

# Copy and edit environment file
cp .env.example .env
nano .env

# Start Docker containers
docker-compose up -d

# Wait for services to be healthy (~60 seconds)
docker-compose ps

# Access WordPress admin
# Local: http://localhost
# Production: https://admin.lapambele.com
```

Complete WordPress setup:
1. Install WordPress (select Español)
2. Install plugins: WooCommerce, Redis Object Cache, Wompi
3. Activate pambele-gigs plugin
4. Generate WooCommerce REST API keys

**Full instructions:** See `backend/README.md`

### 2. Frontend (Astro)

```bash
cd frontend

# Install dependencies
npm install

# Copy and edit environment file
cp .env.example .env
nano .env

# Start dev server
npm run dev

# Open http://localhost:4321
```

**Full instructions:** See `frontend/README.md`

## Development Workflow

### Local Development

1. **Start backend:**
   ```bash
   cd backend && docker-compose up -d
   ```

2. **Start frontend:**
   ```bash
   cd frontend && npm run dev
   ```

3. **Add content:**
   - WordPress admin: http://localhost
   - Add toques (concerts) via custom post type
   - Add products via WooCommerce

4. **Frontend auto-updates** on content changes (in dev mode)

### Production Build

```bash
# Backend: Already running via Docker
cd backend && docker-compose up -d

# Frontend: Build static site
cd frontend && npm run build
# → Outputs to frontend/dist/
```

## Deployment

### Backend Deployment

**Prerequisites:**
- VPS with Docker installed
- Domain DNS pointing to server
  - `admin.lapambele.com` → server IP
  - `api.lapambele.com` → server IP

**Steps:**
1. SSH to server
2. Clone repo: `git clone <repo> && cd la-pambe/backend`
3. Copy `.env.example` to `.env` and configure
4. Run: `docker-compose up -d`
5. Caddy auto-configures HTTPS via Let's Encrypt
6. Complete WordPress installation

**Full guide:** `backend/README.md` → Production Deployment

### Frontend Deployment

**Recommended: Cloudflare Pages**

```bash
cd frontend
npm run build
npx wrangler pages deploy dist
```

Set environment variables in Cloudflare dashboard:
- `PUBLIC_WP_API_URL=https://api.lapambele.com/wp-json`
- `PUBLIC_SITE_URL=https://lapambele.com`

**Alternatives:** Netlify, Vercel, VPS (Nginx/Caddy)

**Full guide:** `frontend/README.md` → Deployment

## Project Phases

### ✅ Phase 0: Research & Context Gathering
- [x] Instagram and brand analysis
- [x] Visual style documentation
- [x] Tone of voice guidelines
- [x] Color palette and typography

**Output:** `research/instagram-analysis.md`

### ✅ Phase 1: Docker Infrastructure
- [x] Docker Compose setup
- [x] WordPress + MariaDB + Redis
- [x] Caddy reverse proxy + auto HTTPS
- [x] Health checks and monitoring

**Output:** `backend/docker-compose.yml`, `backend/Caddyfile`

### ✅ Phase 2: WordPress Gigs Plugin
- [x] Custom post type: `toque` (concert)
- [x] Meta fields (fecha, lugar, ciudad, etc.)
- [x] Admin UI in Spanish
- [x] REST API endpoints with filters
- [x] Upcoming/past show queries

**Output:** `backend/plugins/pambele-gigs/`

### ✅ Phase 3: Astro Frontend
- [x] Project setup (Astro + TypeScript + Tailwind)
- [x] Design system (colors, typography)
- [x] Components (Header, Footer, Hero, ToqueCard, etc.)
- [x] Pages (Home, Toques, Tienda, Nosotros, Contacto)
- [x] WordPress API integration
- [x] WooCommerce product pages
- [x] Grain texture overlay (analog aesthetic)

**Output:** `frontend/src/`

### ⏳ Phase 4: Deployment Scripts (Pending)
- [ ] Backend deployment script
- [ ] Frontend deployment script
- [ ] Backup script
- [ ] Initial VPS setup documentation

## Brand Identity

### Visual Style
- **1970s salsa dura aesthetic** - Fania Records era
- **Boxing metaphors** - Kid Pambelé, rounds, fighting
- **High contrast** - Black & white with gold/red accents
- **Grain texture** - Analog, vintage feel
- **Bold typography** - Condensed sans-serif for titles

### Color Palette
- **Black** (#1A1A1A) - Stage elegance
- **Gold** (#D4A853) - Brass, champions
- **Red** (#C41E3A) - Boxing, passion
- **Cream** (#F5F0E6) - Vintage paper
- **Gray** (#2C2C2C) - Text

### Typography
- **Display:** Anton (hero titles)
- **Heading:** Bebas Neue (section titles)
- **Body:** Inter (content)
- **Accent:** Lora (serif accents)

### Tone of Voice
- Spanish (Colombian)
- Street-level but poetic
- Defiant and proud
- Boxing metaphors: "round", "golpe", "defender lo propio"
- Community-focused: "el barrio", "nuestra gente"

**Full details:** `research/instagram-analysis.md`

## Content Management

### Adding a Concert (Toque)

1. WordPress admin → **Toques → Agregar Toque**
2. Fill in:
   - Título: Event name
   - Fecha: YYYY-MM-DD (required)
   - Hora: HH:MM
   - Lugar: Venue name (required)
   - Ciudad: City (required)
   - Precio: Price (e.g., "$50.000 COP")
   - Link de Boletas: Ticket URL
   - Con: Guest artists
   - Agotado: Sold out checkbox
3. Publish
4. Rebuild frontend

### Adding Products

1. WordPress admin → **WooCommerce → Products**
2. Add new product with images, price, description
3. Mark as "Featured" to show on homepage
4. Rebuild frontend

### Managing Pages

Static pages (About, Contact) are in `frontend/src/pages/*.astro`.

For dynamic content, use WordPress Pages and fetch via API.

## API Endpoints

### Toques (Concerts)

```bash
# All toques
GET /wp-json/wp/v2/toques

# Upcoming only
GET /wp-json/wp/v2/toques?proximos=true

# Past only
GET /wp-json/wp/v2/toques?pasados=true
```

### Products (WooCommerce)

```bash
# All products
GET /wp-json/wc/v3/products

# Featured products
GET /wp-json/wc/v3/products?featured=true
```

**API Client:** `frontend/src/lib/api.ts`

## Environment Variables

### Backend (.env)

```env
MYSQL_ROOT_PASSWORD=strong_password
MYSQL_DATABASE=lapambele_wp
MYSQL_USER=lapambele_user
MYSQL_PASSWORD=db_password

WORDPRESS_DB_HOST=db:3306
WORDPRESS_DB_NAME=lapambele_wp
WORDPRESS_DB_USER=lapambele_user
WORDPRESS_DB_PASSWORD=db_password

DOMAIN_ADMIN=admin.lapambele.com
DOMAIN_API=api.lapambele.com
FRONTEND_DOMAIN=https://lapambele.com
```

### Frontend (.env)

```env
PUBLIC_WP_API_URL=https://api.lapambele.com/wp-json
PUBLIC_SITE_URL=https://lapambele.com
WOO_CONSUMER_KEY=ck_...
WOO_CONSUMER_SECRET=cs_...
```

## Assets Needed

Before production deploy, add to `frontend/public/`:

- [ ] **favicon.svg** - Site icon
- [ ] **hero-bg.jpg** - Homepage hero background (band photo)
- [ ] **og-image.jpg** - Social sharing image (1200x630px)

**Recommendations:**
- Use high-contrast B&W band photos with grainy treatment
- Follow La Pambelé brand aesthetic (see research/)

## Manual Post-Build Steps

After infrastructure is running:

1. **Install WordPress plugins:**
   - WooCommerce
   - Redis Object Cache
   - Wompi payment gateway

2. **Configure WooCommerce:**
   - Currency: COP (Colombian Peso)
   - Location: Colombia
   - Enable Wompi
   - Generate REST API keys

3. **Add content:**
   - Upload band photos
   - Add toques (concerts)
   - Add products with images
   - Configure payment gateway credentials

4. **Connect domain DNS:**
   - Point `admin.lapambele.com` to server
   - Point `api.lapambele.com` to server
   - Point `lapambele.com` to frontend host (Cloudflare Pages)

## Troubleshooting

### Backend not accessible

```bash
# Check Docker services
docker-compose ps

# View logs
docker-compose logs -f

# Restart
docker-compose restart
```

### Frontend API errors

Check `.env` has correct `PUBLIC_WP_API_URL`.

Test WordPress API:
```bash
curl http://localhost/wp-json/wp/v2/toques
```

### SSL certificate issues (production)

Caddy auto-requests SSL certificates on first start.

Check logs:
```bash
docker-compose logs caddy
```

Ensure DNS is pointing to server before starting Caddy.

**Full troubleshooting:** See individual README files.

## Performance

**Target metrics:**
- **Lighthouse:** 95+ performance, 100 accessibility
- **Page load:** < 2 seconds
- **First Contentful Paint:** < 1 second

**Optimizations:**
- Static site generation (Astro)
- Image lazy loading
- Redis object cache
- CDN deployment (Cloudflare)
- Minimal JavaScript

## Security

- [x] HTTPS enforced (Caddy)
- [x] WordPress file editing disabled
- [x] CORS headers configured
- [x] Security headers (CSP, XSS, etc.)
- [x] Environment variables not in git
- [ ] Regular WordPress/plugin updates
- [ ] Automated backups (Phase 4)

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile Safari iOS
- Chrome Android

## License

Proprietary - La Pambelé © 2024

---

## Getting Help

- **Backend issues:** See `backend/README.md`
- **Frontend issues:** See `frontend/README.md`
- **API integration:** Check `frontend/src/lib/api.ts`
- **Design guidelines:** See `research/instagram-analysis.md`

## Next Steps

1. ✅ Complete Phase 0-3 (Research, Backend, Frontend)
2. ⏳ **Test local setup:**
   - Start backend: `cd backend && docker-compose up -d`
   - Start frontend: `cd frontend && npm run dev`
   - Add test toque in WordPress
   - Verify it appears on frontend
3. ⏳ **Add production assets:**
   - Band photos for hero background
   - Favicon
   - Social sharing image
4. ⏳ **Phase 4:** Deployment scripts
5. ⏳ **Deploy to production:**
   - Backend → VPS
   - Frontend → Cloudflare Pages
6. ⏳ **Post-launch:**
   - Configure Wompi payment gateway
   - Add real toques and products
   - Setup automated backups

---

**Built with ❤️ for La Pambelé - Salsa brava desde Bogotá**
