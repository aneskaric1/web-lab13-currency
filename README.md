# Currency converter

![CI](https://github.com/aneskaric1/web-lab13-currency/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-currency-rzg2.onrender.com

Converts an amount between eight currencies, including the Bosnian convertible mark (BAM). The rates come from
the public [Frankfurter](https://frankfurter.dev/) API (European Central Bank). The API has no BAM, so the backend
adds it with its fixed rate: 1 EUR = 1.95583 BAM.

## The endpoint

`GET /api/convert.php?amount=100&from=EUR&to=BAM`

```json
{"from":"EUR","to":"BAM","amount":100,"rate":1.95583,"result":195.58,"date":"2026-12-29"}
```

It answers `400` when the amount or the currency is wrong and `502` when the public API fails.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Render builds the `Dockerfile` and deploys `main` only after the CI checks are green
  (*Auto-Deploy: After CI Checks Pass*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/aneskaric1/web-lab13-currency/actions/runs/52776235298
