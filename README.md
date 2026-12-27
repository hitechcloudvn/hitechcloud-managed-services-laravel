# HiTechCloud Managed Services for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Managed Services PHP SDK](https://github.com/hitechcloudvn/hitechcloud-managed-services-sdk) (`hitechcloud/managed-services-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-managed-services-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-managed-services-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/managed-services-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-managed-services-config
```

The service provider and the `HiTechCloudManagedServices` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\ManagedServices\ManagedServicesClient;
use HiTechCloud\Laravel\ManagedServices\Facades\ManagedServices;

$result = ManagedServices::client()->services->service();

// or inject the client
public function show(ManagedServicesClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\ManagedServices\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:managed-services:ping        # check configuration and connectivity
php artisan hitechcloud:managed-services:endpoints   # list the 11 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\ManagedServices\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
