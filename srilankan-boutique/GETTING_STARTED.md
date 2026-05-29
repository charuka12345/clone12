# SareeLanka - Quick Start Guide

## Prerequisites
```bash
# Check versions
node --version   # 18+
npm --version
php --version    # 8.2+
composer --version
```

## 1. Frontend Setup (Nuxt 3)

```bash
cd srilankan-boutique/frontend

# Install dependencies (requires ~500MB free space)
npm install

# Start development server
npm run dev  # http://localhost:3000
```

**If low disk space:**
```bash
# Alternative: use pnpm (smaller footprint)
pnpm install
pnpm dev
```

## 2. Backend Setup (Laravel)

```bash
cd srilankan-boutique/backend

# Install PHP dependencies
composer install

# Create .env file
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start server
php artisan serve --port=8000  # http://localhost:8000
```

## 3. Docker Setup (Recommended)

```bash
cd srilankan-boutique/deploy

# Build and start all services
docker-compose up -d

# View logs
docker-compose logs -f

# Access services:
# Frontend: http://localhost:3000
# Backend: http://localhost:8000
# MySQL: localhost:3306
```

## 4. Manual Setup (No Docker)

### Frontend:
```bash
cd frontend
npm install
npm run dev
```

### Backend:
```bash
cd backend
composer install
php artisan migrate --seed
php artisan serve --port=8000
```

### Create database:
```sql
CREATE DATABASE sareelanka;
CREATE USER 'sareelanka'@'localhost' IDENTIFIED BY 'secret';
GRANT ALL PRIVILEGES ON sareelanka.* TO 'sareelanka'@'localhost';
```

## 5. Create Required Files

### Frontend `.env`:
```bash
NUXT_API_BASE=http://localhost:8000/api/v1
```

### Backend `.env`:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sareelanka
DB_USERNAME=sareelanka
DB_PASSWORD=secret
```

## Quick Commands

| Task | Command |
|------|---------|
| Start frontend dev | `npm run dev` |
| Build for production | `npm run build` |
| Generate static site | `npm run generate` |
| Start Laravel server | `php artisan serve` |
| Run migrations | `php artisan migrate` |
| Clear caches | `php artisan optimize:clear` |
| Docker logs | `docker-compose logs -f` |

## Project Structure
```
srilankan-boutique/
├── frontend/    # Nuxt 3 (npm run dev)
├── backend/     # Laravel (php artisan serve)
└── deploy/      # Docker (docker-compose up)
```

Start with: `docker-compose up -d` or `npm run dev` inside frontend/