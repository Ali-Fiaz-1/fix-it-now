# Fix It Now Garage Doors

Website project for Fix It Now Garage Doors.

| Path | What it is |
| --- | --- |
| [`website/`](website/) | The Laravel 12 site (28 pages: home, service hubs, 11 services, 10 locations, About, Contact, Blog, FAQ). See [website/README.md](website/README.md). |
| `research/` | Screenshots and visual-check scripts from the build |
| `Fix It Now Garage Door.xlsx` | Content and URL-structure workbook the site was built from |
| `SIS Clients - All Info & GMB Sheet.xlsx` | Client and Google Business Profile details (**private: keep this repo private**) |

## Run locally

```bash
cd website
composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. Tests: `php artisan test`.
