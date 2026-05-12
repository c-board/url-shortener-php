# URL Shortener PHP

A PHP backend that mirrors the Java Spring Boot URL shortener API.

## API

- `POST /api/shorten`
  - Body: plain text long URL
  - Header: `Content-Type: text/plain`
  - Response: full short URL, for example `http://localhost:8080/abc1234`

- `GET /{shortId}`
  - Redirects with `302 Location: {longUrl}` when found
  - Returns `404 URL not found` when missing

## Configuration

The app uses the same PostgreSQL-style environment variables as the Java backend:

```bash
PGHOST=localhost
PGPORT=5432
PGDATABASE=railway
PGUSER=postgres
PGPASSWORD=password
PORT=8080
APP_BASE_URL=http://localhost:8080
```

`APP_BASE_URL` replaces the Java backend's `app.base-url` property. If it is not set, the app defaults to `http://localhost:${PORT}`.

The `url` table is created automatically if it does not already exist.

## Run Locally

```bash
composer run start
```

Or without Composer:

```bash
php -S 0.0.0.0:${PORT:-8080} -t public public/index.php
```

## Test With curl

```bash
curl -X POST -H "Content-Type: text/plain" -d "https://www.example.com" http://localhost:8080/api/shorten
```
