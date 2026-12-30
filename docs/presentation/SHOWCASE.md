<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Managed Services for Laravel"></p>

# HiTechCloud Managed Services for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Service list, renewals and status updates inside your Laravel back office.

Download: [PowerPoint](hitechcloud-managed-services-laravel-en.pptx) · [PDF](hitechcloud-managed-services-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Renewal dates are typed into the back office by hand | A scheduled job synchronises services and due dates |
| Nobody knows if the settings on the new server are right | hitechcloud:managed-services:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Filter by product; Renew and change cycle; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/managed-services-laravel | This package: provider, facade, config file and commands |
| hitechcloud/managed-services-sdk | PHP client with 11 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-managed-services.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/managed-services-laravel:^0.1
php artisan vendor:publish \
  --tag=hitechcloud-managed-services-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:managed-services:ping
php artisan hitechcloud:managed-services:endpoints
```

## Before you deploy

- **No operations inside the service.** Scaling a cluster or running a query is not part of this API
- **Renew and cancel are real.** Try both on OTE first: production calls create invoices or cancellations
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-managed-services-laravel-en.pdf)
