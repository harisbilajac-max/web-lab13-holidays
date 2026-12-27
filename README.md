# Public Holidays

![CI](https://github.com/harisbilajac-max/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays.onrender.com

Shows the public holidays of a country for a chosen year, the next one, and how many fall on a weekend. IT 2001 Web Programming, Lab 13.

## How it works

`public/js/app.js` calls `api/holidays.php`. That endpoint gets the data from [Nager.Date](https://date.nager.at/) with `src/NagerDateClient.php` and prepares it with `src/Holidays.php`. The browser never calls Nager.Date directly.

| Endpoint | Answer |
|---|---|
| `GET /api/holidays.php?country=BA&year=2027` | holidays as JSON |
| `GET /api/health.php` | status and the live commit |

## Run it locally

```bash
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```

## Deployment

GitHub Actions runs the tests on every push. The platform deploys `main` only after the checks pass.

## Red run (not deployed)

https://github.com/harisbilajac-max/web-lab13-holidays/actions/runs/52134855211

Link added after Task 5.
