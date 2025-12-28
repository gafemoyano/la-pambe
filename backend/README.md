# La Pambelé - WordPress Backend

Headless WordPress setup for La Pambelé website with Docker, MariaDB, Redis, and Caddy.

## Architecture

- **WordPress** (PHP 8.3-FPM) - Headless CMS
- **MariaDB 11** - Database
- **Redis** - Object caching
- **Caddy** - Reverse proxy with automatic HTTPS

## Quick Start (Local Development)

### 1. Prerequisites

- Docker & Docker Compose installed
- Ports 80, 443 available (or modify for development)

### 2. Setup Environment

```bash
# Copy environment template
cp .env.example .env

# Edit .env with your values
nano .env
```

For **local development**, use these in `.env`:
```env
MYSQL_ROOT_PASSWORD=rootpass
MYSQL_DATABASE=lapambele_wp
MYSQL_USER=lapambele_user
MYSQL_PASSWORD=dbpassword

WORDPRESS_DB_HOST=db:3306
WORDPRESS_DB_NAME=lapambele_wp
WORDPRESS_DB_USER=lapambele_user
WORDPRESS_DB_PASSWORD=dbpassword

DOMAIN_ADMIN=localhost
DOMAIN_API=localhost
FRONTEND_DOMAIN=http://localhost:4321
```

### 3. Start Services

```bash
cd backend
docker-compose up -d
```

### 4. Wait for Health Checks

```bash
# Check service status
docker-compose ps

# Watch logs
docker-compose logs -f
```

Services should show `healthy` status. Initial startup takes ~60 seconds.

### 5. Access WordPress

**Local development:**
- Admin: `http://localhost` (or your configured port)
- API: `http://localhost/wp-json`

**Production:**
- Admin: `https://admin.lapambele.com`
- API: `https://api.lapambele.com/wp-json`

### 6. Complete WordPress Installation

1. Navigate to admin URL
2. Select language: **Español (Colombia)**
3. Create admin user:
   - Username: `admin` (or custom)
   - Password: Use strong password
   - Email: Your admin email
4. Click "Instalar WordPress"

## Initial WordPress Configuration

### Install Required Plugins

1. **WooCommerce**
   ```
   Plugins → Add New → Search "WooCommerce" → Install → Activate
   ```

2. **Redis Object Cache**
   ```
   Plugins → Add New → Search "Redis Object Cache" → Install → Activate
   Settings → Redis → Enable Object Cache
   ```

3. **Wompi Payment Gateway for WooCommerce**
   ```
   Plugins → Add New → Search "Wompi" → Install → Activate
   ```

4. **Custom Plugin: Pambele Gigs**
   ```
   Will be created in Phase 2 of development
   Located in: backend/plugins/pambele-gigs/
   ```

### Configure WooCommerce

1. Run WooCommerce setup wizard
2. Store Details:
   - Currency: **COP (Colombian Peso)**
   - Location: **Colombia**
3. Enable Wompi payment gateway
4. Generate REST API keys:
   ```
   WooCommerce → Settings → Advanced → REST API
   → Add Key
   Description: "Frontend API"
   User: admin
   Permissions: Read/Write
   ```
   **Save the Consumer Key and Consumer Secret** - needed for frontend.

### Enable WordPress REST API

REST API is enabled by default. Test:
```bash
curl http://localhost/wp-json/wp/v2/posts
```

### Permalinks Settings

```
Settings → Permalinks → Post name (recommended)
```

## Custom Plugin Directory

Custom plugins go in `backend/plugins/` and are mounted into the container:

```
backend/
├── plugins/
│   ├── pambele-gigs/     # Custom Gigs plugin (Phase 2)
│   │   ├── pambele-gigs.php
│   │   └── ...
│   └── ...
```

Plugins are mounted as **read-only** in production for security.

## Docker Commands

```bash
# Start services
docker-compose up -d

# Stop services
docker-compose down

# View logs
docker-compose logs -f [service_name]

# Restart a service
docker-compose restart wordpress

# Access WordPress container
docker-compose exec wordpress bash

# Access database
docker-compose exec db mysql -u lapambele_user -p

# Check Redis cache
docker-compose exec redis redis-cli
> KEYS *
```

## Backup & Restore

### Backup Database

```bash
# Export database
docker-compose exec db mysqldump -u root -p lapambele_wp > backup_$(date +%Y%m%d).sql

# Or use script (Phase 4)
./scripts/backup.sh
```

### Restore Database

```bash
# Import database
docker-compose exec -T db mysql -u root -p lapambele_wp < backup_20241228.sql
```

### Backup WordPress Files

```bash
# Backup uploads
docker-compose exec wordpress tar -czf /tmp/uploads.tar.gz wp-content/uploads/
docker-compose cp wordpress:/tmp/uploads.tar.gz ./uploads_backup.tar.gz
```

## Production Deployment

### DNS Configuration

Before deploying, point your domains to the server:

```
admin.lapambele.com  →  A record  →  YOUR_SERVER_IP
api.lapambele.com    →  A record  →  YOUR_SERVER_IP
```

Verify DNS propagation:
```bash
dig admin.lapambele.com
dig api.lapambele.com
```

### Production Environment Variables

Update `.env` with production values:

```env
MYSQL_ROOT_PASSWORD=STRONG_RANDOM_PASSWORD_HERE
MYSQL_PASSWORD=STRONG_RANDOM_PASSWORD_HERE
DOMAIN_ADMIN=admin.lapambele.com
DOMAIN_API=api.lapambele.com
FRONTEND_DOMAIN=https://lapambele.com
```

### Start Production Services

```bash
docker-compose up -d
```

Caddy will automatically:
- Request SSL certificates from Let's Encrypt
- Configure HTTPS redirects
- Set up HTTP/3 support

### Monitor Logs

```bash
# Watch all logs
docker-compose logs -f

# Watch Caddy (SSL/proxy)
docker-compose logs -f caddy

# Watch WordPress
docker-compose logs -f wordpress
```

### First-Time SSL Certificate

The first startup takes ~30 seconds as Caddy requests SSL certificates. Watch logs:

```bash
docker-compose logs -f caddy
```

You should see:
```
certificate obtained successfully
serving initial configuration
```

## Security Checklist

- [ ] Strong database passwords in `.env`
- [ ] `.env` file NOT committed to git
- [ ] WordPress admin uses strong password
- [ ] File editing disabled in WordPress (set in docker-compose)
- [ ] Redis object cache enabled
- [ ] Regular backups scheduled
- [ ] Firewall rules configured (allow 80, 443, 22)
- [ ] SSH key-based authentication only
- [ ] WordPress and plugins kept updated

## Troubleshooting

### Port Already in Use

If ports 80/443 are in use:

**Option 1:** Stop conflicting services
```bash
sudo systemctl stop apache2  # or nginx
```

**Option 2:** Use different ports (development only)

Edit `docker-compose.yml`:
```yaml
caddy:
  ports:
    - "8080:80"
    - "8443:443"
```

### Services Not Healthy

Check logs:
```bash
docker-compose logs [service_name]
```

Common issues:
- **db**: Wrong password in env vars
- **wordpress**: Database not ready (wait 60s)
- **caddy**: DNS not pointing to server (prod)

### Redis Not Connecting

```bash
# Check Redis is running
docker-compose exec redis redis-cli ping
# Should return: PONG

# Check WordPress can reach Redis
docker-compose exec wordpress nc -zv redis 6379
```

### Can't Access Admin

Check Caddy logs for SSL issues:
```bash
docker-compose logs caddy
```

For local development, ensure DNS resolution:
```bash
# Add to /etc/hosts (Linux/Mac)
127.0.0.1 admin.lapambele.local
127.0.0.1 api.lapambele.local
```

### WordPress Permissions

If file upload fails:
```bash
docker-compose exec wordpress chown -R www-data:www-data /var/www/html/wp-content/uploads
```

## File Structure

```
backend/
├── docker-compose.yml      # Service definitions
├── Caddyfile              # Reverse proxy config
├── .env                   # Environment variables (not in git)
├── .env.example           # Template
├── .gitignore
├── plugins/               # Custom plugins
│   └── pambele-gigs/     # Gigs plugin (Phase 2)
└── README.md             # This file
```

## Next Steps

1. ✅ **Phase 1**: Docker infrastructure (you are here)
2. **Phase 2**: Create `pambele-gigs` plugin for shows/concerts
3. **Phase 3**: Build Astro frontend
4. **Phase 4**: Deployment scripts

## Support

For issues or questions:
- Check logs: `docker-compose logs -f`
- Verify health: `docker-compose ps`
- Restart: `docker-compose restart [service]`

## License

Proprietary - La Pambelé © 2024
