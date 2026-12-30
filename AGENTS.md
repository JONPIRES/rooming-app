# Rooming app

Room-booking app for small hotels.

- `api/`: JSON API in plain PHP 8.5 and MySQL 8.4, no framework.
- `web/`: SvelteKit single-page app with Svelte 5, TypeScript and Tailwind CSS 4.

## Commands

Run from the repository root:

- Start the database: `docker compose up -d --wait`
- Install the API: `cd api && composer install`
- Run the API: `cd api && php -S localhost:8000 -t public public/index.php`
- Check a PHP file's syntax: `php -l <file>`
- Install the front end: `cd web && npm install`
- Run the front end (needs the API running): `cd web && npm run dev`
- Check the front end: `cd web && npm run check && npm run lint && npm test && npm run build`

`api/database/schema.sql` and `seed.sql` only run when the database is first created.
Applying a schema change means recreating it with `docker compose down -v`, which
deletes all data. Ask first.

## Architecture

API requests go: `api/public/index.php` → Controller → Service → Repository.

- `index.php` creates the objects, matches routes and turns exceptions into HTTP status codes.
- Controllers read and validate input. No business rules or SQL.
- Services hold business rules and throw exceptions. Rooms have no business rules yet,
  so `RoomController` calls its repository directly.
- Repositories contain all the SQL and return model objects.
- The front end calls the API through `/api`, for example `/api/rooms`. In development Vite
  forwards it to port 8000 without the `/api` prefix (`web/vite.config.ts`).

## Booking rules

- Dates are `Y-m-d` calendar dates, never timestamps.
- Check-out must be after check-in.
- New bookings cannot check in before today. This lives in `BookingService`, not `Booking`,
  because past bookings must still load from the database.
- Back-to-back stays are allowed: one guest can check out on the day the next checks in.
- Overlapping bookings for the same room return `409`. Invalid input returns `400`.

## Code rules

- Start every PHP file with `declare(strict_types=1);`.
- Use prepared statements for any SQL with input.
- Cast database values to the type the model expects. `DECIMAL` arrives as a string.
- Declare foreign keys as `FOREIGN KEY (...) REFERENCES ...` on their own line. MySQL 8
  silently ignores `REFERENCES` written on a column.
- Ask before adding a dependency or changing `schema.sql`.

## Front-end rules

- Use Svelte 5 runes (`$state`, `$derived`, `$props`), not the older `export let` or `$:`.
- Style with Tailwind classes.
- Show the API's `error` message to the user when a request fails.

## Known gaps

- Two simultaneous requests can still double-book a room: the overlap check and the
  insert are not in one transaction.
- "Today" uses the server's timezone (UTC by default), not the hotel's.
- The API has no automated tests yet.

## Git

- Work on a branch and open a draft pull request. Never merge.
- Update this file in the same commit as any change that makes it wrong.
