# G-Scores

Laravel application for importing the raw `diem_thi_thpt_2024.csv` exam data, looking up scores by registration number, reporting score ranges by subject, and ranking the top 10 Group A students.

## Features

- Import `storage/app/diem_thi_thpt_2024.csv` into the `students` table through migration and seeder.
- Lookup student scores by 8-digit registration number.
- Report score ranges by subject:
  - `>= 8`
  - `>= 6 and < 8`
  - `>= 4 and < 6`
  - `< 4`
- Responsive dashboard with chart and report table.
- Top 10 Group A ranking using Math, Physics, and Chemistry.
- OOP subject layer in `app/Services/Subjects`.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite by default

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

The CSV file must be available at:

```text
storage/app/diem_thi_thpt_2024.csv
```

If the `students` table already has data, `StudentSeeder` skips the CSV import to avoid duplicate rows.

## Docker

Docker is optional in the assignment, but this project includes a basic setup.

```bash
docker compose up --build
```

Then open:

```text
http://127.0.0.1:8080
```

Import the CSV inside the running container:

```bash
docker compose exec app php artisan db:seed
```

The compose setup uses MySQL 8. Inside Docker, Laravel connects to `DB_HOST=mysql`. MySQL is exposed on host port `3307`, so it does not conflict with a local MySQL server on `3306`.

## Development

```bash
npm run dev
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

## Tests

```bash
php artisan test
```

## Deployment

Docker deploy flow:

1. Put production values in environment variables, especially `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, and database settings.
2. Build the image:

```bash
docker build -t g-scores .
```

3. Run migrations on the server:

```bash
php artisan migrate --force
```

4. Import the CSV once:

```bash
php artisan db:seed
```

5. Start the app container and expose port `8000`.

For a real public deployment, use a provider that can run Docker containers, such as Fly.io, Render, Railway, or a VPS. SQLite is fine for demo/submission, but PostgreSQL or MySQL is safer for production because container filesystems can be ephemeral.
