# Coding Challenge Solution

This repository contains a PHP backend that fetches item data from the provided sample API and a React frontend that renders the data as a responsive, filterable, sortable listing.

## Project Structure

- `api/`: provided sample API served by Docker on port `8000`
- `public/`: backend entrypoint served on port `8080`
- `src/`: backend domain, application, infrastructure, and HTTP classes
- `tests/`: backend PHPUnit coverage
- `frontend/`: Vite React TypeScript application served on port `5173`

## How To Run

### Fastest option: start everything with Docker Compose

```bash
docker compose up --build
```

Available services:

- Sample API: `http://localhost:8000`
- Backend API: `http://localhost:8080/items`
- React UI: `http://localhost:5173`

This command installs backend and frontend dependencies inside containers on startup and serves the UI in development mode through Vite, which proxies `/items` requests to the backend service.

### Step-by-step Docker workflow

### 1. Install backend dependencies

If you do not have Composer locally, use Docker:

```bash
docker run --rm -v "$PWD:/app" -w /app composer:2 install
```

### 2. Start the upstream sample API and backend

```bash
docker compose up -d api backend
```

Available services:

- Sample API: `http://localhost:8000`
- Backend API: `http://localhost:8080/items`

### 3. Install frontend dependencies

```bash
docker run --rm -v "$PWD/frontend:/app" -w /app node:20 npm install
```

### 4. Run the frontend in development

```bash
docker run --rm -it -p 5173:5173 -v "$PWD/frontend:/app" -w /app node:20 npm run dev -- --host 0.0.0.0
```

The React UI will be available at `http://localhost:5173`.

## How To Test

### Backend checks

```bash
docker run --rm -v "$PWD:/app" -w /app composer:2 test
docker run --rm -v "$PWD:/app" -w /app composer:2 lint
docker run --rm -v "$PWD:/app" -w /app composer:2 analyse
```

### Frontend build

```bash
docker run --rm -v "$PWD/frontend:/app" -w /app node:20 npm run build
```

### Manual API checks

```bash
curl "http://localhost:8080/items"
curl "http://localhost:8080/items?status=active"
curl "http://localhost:8080/items?status=inactive"
curl "http://localhost:8080/items?search=al"
curl "http://localhost:8080/items?sort=name&direction=desc"
curl "http://localhost:8080/items?sort=active&direction=asc"
```

## Assumptions

- The provided `api/` service is treated as the external upstream source of truth.
- The upstream payload guarantees `name` and `active` fields.
- Search should be case-insensitive and operate on the `name` field only.
- Invalid filter or sort parameters should fall back to safe defaults instead of returning a `400` error.
- The frontend can remain a single-page interface because pagination and authentication were not required.

## Design Decisions

- The backend solution is separated from the provided sample API instead of modifying the sample directly. This keeps the challenge implementation focused on the fetcher/service layer the prompt asked for.
- The backend exposes a dedicated `/items` endpoint that the React app consumes. Filtering and sorting are handled server-side so the frontend stays simple and the API contract is explicit.
- The original snippet behavior is preserved inside `ItemService::getActiveUppercaseNames()` and covered by tests, while the UI uses the richer list endpoint.
- PHPUnit is used instead of Pest because the starter repository did not include a lockfile and the declared Pest range did not resolve cleanly from a fresh install. PHPUnit keeps `composer test` stable.
- The UI uses Vite, React, and TypeScript for a small modern frontend with quick setup and predictable builds.
- The mobile layout switches from a table to stacked cards instead of relying on horizontal scrolling.

## Trade-offs

- The backend uses plain PHP entrypoints rather than a full framework. That keeps the implementation small and easy to review, but it means less built-in routing and request abstraction.
- The endpoint currently supports only the fields needed for the challenge. With more time, I would add stronger request/response abstractions and more formal integration tests around the HTTP layer.
- The frontend keeps state in React component state only. With more time, I would mirror filters and sorting in the URL so the screen is shareable and refresh-safe.
- There are no frontend automated tests in this submission. Given the timebox, the focus stayed on backend coverage plus manual verification of the UI interactions.

## Reference Commands

Stop the compose services:

```bash
docker compose down
```

Inspect logs:

```bash
docker logs coding-challenge-api
docker logs coding-challenge-backend
docker logs coding-challenge-frontend
```
