# Sales Challenge

A full stack sales management application built with **Laravel 10** (API) + **Vue 3** (SPA), containerized with Docker and MySQL 8.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2, Laravel 10, Laravel Sanctum |
| Frontend | Vue 3, Vite, Pinia, Vue Router 4 |
| UI Grid | AG Grid Community |
| UI Charts | AG Charts Community |
| Styling | Tailwind CSS v4 |
| Database | MySQL 8.0 |
| Container | Docker + Docker Compose |

---

## Project Structure

```
alix-sales-challenge/
├── docker-compose.yml
├── docker/
│   ├── backend/        # PHP-FPM Dockerfile + entrypoint
│   ├── frontend/       # Node Dockerfile
│   └── nginx/          # Nginx config (reverse proxy for Laravel)
├── backend/            # Laravel 10 API
└── frontend/           # Vue 3 SPA
```

---

## Setup & Running

### Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running

### Start the application (single command)

```bash
docker compose up --build
```

The first run will:
1. Build all Docker images
2. Install Composer and npm dependencies
3. Run database migrations
4. Seed the database with sample data

> The backend entrypoint waits for MySQL to be ready before running migrations, so startup may take ~30-60 seconds on the first run.

---

## Access

| Service | URL |
|---|---|
| **Frontend** | http://localhost:5173 |
| **Backend API** | http://localhost:8000/api |
| **MySQL** | localhost:3306 (internal only) |

### Default Credentials

| Field | Value |
|---|---|
| Email | `admin@example.com` |
| Password | `password` |

---

## API Endpoints

### Auth
```
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout        (auth required)
GET  /api/auth/me            (auth required)
```

### Resources (all require auth)
```
GET/POST       /api/clients
GET/PUT/DELETE /api/clients/{id}

GET/POST       /api/products
GET/PUT/DELETE /api/products/{id}

GET/POST       /api/services
GET/PUT/DELETE /api/services/{id}

GET/POST       /api/sales
GET/DELETE     /api/sales/{id}
```

### Dashboard
```
GET /api/dashboard/summary
GET /api/dashboard/sales-by-day   ?date_from=&date_to=
GET /api/dashboard/top-clients    ?limit=5
GET /api/dashboard/top-products   ?limit=5
```

---

## Features

### Authentication
- Token-based auth via Laravel Sanctum
- Protected routes with Vue Router navigation guards

### CRUD Management
- **Clients** — create, edit, delete, activate/deactivate
- **Products** — manage inventory with stock tracking
- **Services** — can optionally depend on a product's stock

### New Sale
- Select client + date
- Dynamically add products and/or services
- Real-time total calculation
- Inline business rule validation feedback

### Sales Listing (AG Grid)
- Filter by date range and client
- Daily sequence column (purchase #N of the day for that client)
- Row click opens detail modal with all items

### Dashboard (AG Charts)
- Daily revenue line chart (last 30 days)
- Top 5 clients bar chart
- Products vs Services pie chart
- Top items by quantity sold

---

## Business Rules

| # | Rule |
|---|---|
| 1 | Only products with `stock > 0` and active services can be sold |
| 2 | Each sale records its daily sequence per client (1st, 2nd purchase of the day) |
| 3 | A product cannot be sold to more than 3 different clients on the same day |
| 4 | A service with `required_product_id` set is only available if that product has stock |
| 5 | A sale can include multiple products and/or services |

---

## Seed Data

The database is seeded automatically on first run with:

| Entity | Count |
|---|---|
| Users | 1 (admin) |
| Clients | 15 |
| Products | 20 (mix of in-stock and out-of-stock) |
| Services | 10 (some with product dependencies) |
| Sales | ~50 (spread over last 60 days) |

---

## Stop the application

```bash
docker compose down
```

To also remove the database volume (reset all data):
```bash
docker compose down -v
```

  - Frontend: http://localhost:5173                                                                                                                  
  - API: http://localhost:8000/api
  - Login: admin@example.com / password          