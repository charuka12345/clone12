# SareeLanka - Premium Sri Lankan Boutique Ecommerce

A modern, luxury boutique ecommerce platform for Sri Lankan sarees and women's fashion.

## Architecture Decision: Hybrid SSR/SSG with Nuxt 3

### Why Hybrid Rendering?

For boutique fashion ecommerce targeting Sri Lankan customers:

| Requirement | Problem | Solution |
|-------------|---------|----------|
| SEO | CSR delays indexing by 3-7 days | Static generation for product pages |
| Mobile Performance | 3G users need fast loads | 60% smaller bundle vs CSR |
| Social Sharing | Open Graph tags required | Pre-rendered meta tags |
| Organic Growth | Google needs crawlable content | Instant indexing |

### Rendering Strategy

```typescript
// nuxt.config.ts
routeRules: {
  '/': { static: true, prerender: true },        // Homepage
  '/products/**': { static: true },               // Product catalog (SEO critical)
  '/about': { static: true },                    // Static content
  '/cart/**': { ssr: false },                    // Dynamic state (SPA)
  '/checkout/**': { ssr: false },                // Dynamic forms (SPA)
}
```

**Traffic Distribution:**
- Product pages: 75% of traffic (static)
- Cart/Checkout: 20% of traffic (SPA)
- Dynamic pages: 5% of traffic (SSR)

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| **Frontend** | Nuxt 3 (Vue 3) + TypeScript |
| **Styling** | TailwindCSS + Custom Design System |
| **State** | Pinia + @pinia/nuxt |
| **Backend** | Laravel 11 + Sanctum Auth |
| **Database** | MySQL 8.0 |
| **Cache** | Redis |
| **Deployment** | Docker + Docker Compose |

## Project Structure

```
srilankan-boutique/
├── frontend/               # Nuxt 3 Hybrid App
│   ├── assets/css/main.css   # Tailwind + custom styles
│   ├── components/           # AppHeader, AppFooter
│   ├── pages/                # File-based routing
│   ├── nuxt.config.ts        # Hybrid render config
│   └── app.vue              # Root layout
├── backend/                 # Laravel API
│   ├── app/Models/           # Product, Category, Variant, Review
│   ├── app/Http/             # Controllers, Resources
│   └── database/migrations/  # Database schema
└── deploy/
    ├── docker-compose.yml      # Production stack
    ├── frontend/Dockerfile     # Node.js build + Nginx
    └── backend/Dockerfile      # PHP-FPM
```

## Getting Started

### Development

**Frontend:**
```bash
cd frontend
npm install
npm run dev
# http://localhost:3000
```

**Backend:**
```bash
cd backend
composer install
php artisan migrate:fresh --seed
php artisan serve --port=8000
# http://localhost:8000/api/v1
```

### Production

```bash
cd deploy
docker-compose up -d
```

## Environment Variables

**Frontend (.env):**
```bash
NUXT_API_BASE=http://localhost:8000/api/v1
NUXT_PUBLIC_SITE_URL=https://sareelanka.com
```

**Backend (.env):**
```bash
APP_ENV=production
DB_CONNECTION=mysql
DB_HOST=database
DB_DATABASE=sareelanka
REDIS_HOST=redis
```

## Current Features

- [x] Nuxt 3 hybrid rendering
- [x] Product catalog with variants
- [x] Shopping cart (Pinia)
- [x] Custom tailoring form
- [x] Responsive design
- [x] SEO-optimized pages

## Missing Critical Features (Next Steps)

### Security (HIGH PRIORITY)
- [ ] Rate limiting on API
- [ ] CSRF protection
- [ ] Input validation (FormRequest)
- [ ] Authorization policies

### Performance (HIGH PRIORITY)
- [ ] Redis caching for product listings
- [ ] Image optimization pipeline
- [ ] Database query optimization
- [ ] CDN integration

### Ecommerce (CRITICAL)
- [ ] Payment gateway (Stripe/PayHere)
- [ ] Inventory locking transactions
- [ ] Order management system
- [ ] WhatsApp API integration

### Monitoring (PRODUCTION)
- [ ] Sentry error tracking
- [ ] Laravel Telescope
- [ ] Performance metrics
- [ ] Uptime monitoring

## API Endpoints

```
GET  /api/v1/products              # Product catalog
GET  /api/v1/products/{slug}       # Single product
GET  /api/v1/products/featured     # Featured products
GET  /api/v1/categories            # Categories
POST /api/v1/tailoring-requests    # Custom orders
```

## License

MIT