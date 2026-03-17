# Laravel API Scaffold

A production-ready Laravel 13 API starter with token-based authentication via Sanctum, role-based access control using Spatie Permission, structured request validation, API versioning, and a Docker Compose setup for local development.

## Tech Stack

- **Laravel 13** / **PHP 8.5**
- **Laravel Sanctum 4** — Token-based API authentication
- **Spatie Laravel Permission 6** — Role and permission management
- **PostgreSQL 17** — Primary database
- **Redis 7** — Cache, queue, and rate limiting backend
- **Docker + Docker Compose** — Local development environment
- **Laravel Pint** — Code style (PSR-12)
- **PHPStan (Larastan)** — Static analysis at level 8
- **Pest 4** — Testing framework
- **Laravel Horizon** — Queue monitoring

## Getting Started

### Docker (recommended)

```bash
docker compose up -d
docker compose exec app php artisan migrate --seed
```

### Local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
composer run dev
```

## API Endpoints

All endpoints are prefixed with `/api/v1`.

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/auth/register` | Register a new user |
| POST | `/auth/login` | Login and receive token |
| POST | `/auth/logout` | Revoke current token |
| GET | `/auth/me` | Get authenticated user |

### Users (requires authentication)

| Method | Endpoint | Permission | Description |
|--------|----------|------------|-------------|
| GET | `/users` | `users.list` | List users (paginated) |
| GET | `/users/{id}` | `users.show` | Show user details |
| POST | `/users` | `users.create` | Create a user |
| PUT | `/users/{id}` | `users.update` | Update a user |
| DELETE | `/users/{id}` | `users.delete` | Delete a user |

### Authentication

All protected routes require a Bearer token in the `Authorization` header:

```
Authorization: Bearer {token}
```

### Response Format

All responses use a consistent envelope:

```json
{
  "success": true,
  "message": "OK",
  "data": { ... }
}
```

Paginated responses include a `meta` object with `current_page`, `last_page`, `per_page`, and `total`.

## Roles

| Role | Permissions |
|------|-------------|
| admin | Full CRUD on users, role assignment |
| editor | List and view users |
| viewer | List users only |

## Testing

```bash
php artisan test --compact
./vendor/bin/pest --coverage --min=80
./vendor/bin/phpstan analyse --level=8
```

## Architecture

```
app/
├── Http/
│   ├── Controllers/Api/V1/   → Versioned controllers
│   ├── Requests/              → Form request validation
│   ├── Resources/             → API resource transformers
│   └── Middleware/             → Auth, rate limit
├── Models/                    → Eloquent models
├── Services/                  → Business logic layer
├── Repositories/              → Data access layer
└── Policies/                  → Authorization policies
```

## Deployment

Designed for AWS ECS Fargate + RDS PostgreSQL + ElastiCache Redis. See `.github/workflows/deploy.yml` for the CI/CD pipeline.