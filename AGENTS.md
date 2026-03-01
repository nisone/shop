# AGENTS.md

This file provides guidance to agents when working with code in this repository.

## Build/Lint/Test Commands

```bash
composer test      # Runs lint + php artisan test (clears config first)
composer lint      # Runs pint in parallel
npm run dev        # Vite dev server
npm run build      # Build frontend assets
php artisan test --compact  # Run tests compactly
```

## Project-Specific Gotchas

- **Flux UI Credentials**: Composer requires Flux UI credentials. Add to `composer.json` or CI:
  ```
  composer config http-basic.composer.fluxui.dev "$FLUX_USERNAME" "$FLUX_LICENSE_KEY"
  ```
  Without this, `composer install` will fail.

- **Test Database**: Tests use SQLite in-memory (`:memory:`) - defined in `phpunit.xml`. Do not assume MySQL/PostgreSQL.

- **Config Clear**: The `composer test` script runs `php artisan config:clear` first. If tests fail unexpectedly, ensure config is fresh.

- **Frontend Build**: Vite 7 + Tailwind CSS 4. Run `npm run build` after changes or if you see Vite manifest errors.

- **Auth**: Uses Laravel Fortify with two-factor authentication enabled. Test files are in `tests/Feature/Auth/`.
