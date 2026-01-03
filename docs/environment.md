# Environment setup notes

This repository tracks the Laravel Accounting & Finance Management System plan. Before building features, capture the runtime decisions that will guide every development sprint.

## Current focus
1. Follow `todo.md` in order: foundation → auth → dashboard → domain modules.
2. Keep the shared API response format (`success`, `data`, `message`, `meta`) central to controllers and handlers.
3. Every module must follow the 10-step implementation pattern from migrations through audit logging.

## Database configuration strategy

- **Development**: Use SQLite to keep the local setup frictionless. Create a writable `database/database.sqlite` file and point `.env` values as follows:

  ```env
  DB_CONNECTION=sqlite
  DB_DATABASE=/absolute/path/to/database/database.sqlite
  ```

  An environment-specific config loader (typically `config/database.php`) should fall back to SQLite whenever `APP_ENV` is not `production`.

- **Production**: Keep PostgreSQL as the canonical engine. Set the `.env` file when deploying with the standard keys:

  ```env
  DB_CONNECTION=pgsql
  DB_HOST=...
  DB_PORT=5432
  DB_DATABASE=...
  DB_USERNAME=...
  DB_PASSWORD=...
  ```

  Ensure that migrations run against Postgres and that any schema features used later (JSON columns, enums, etc.) are compatible with it.

## Next practical steps

1. Scaffold the Laravel 10 skeleton so we have the base directories the plan requires (models, services, controllers, etc.).
2. Create the SQLite file and verify `php artisan migrate` succeeds in the local environment.
3. Start phase 1 items: set up API helpers, base repository/service, and centralized exception handling.

Use this document to remind the team how the DB layers will diverge between environments during the early builds.
