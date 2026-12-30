<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Storage for Laravel"></p>

# HiTechCloud Storage for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Create buckets, issue S3 keys and watch usage from Laravel.

Download: [PowerPoint](hitechcloud-storage-laravel-en.pptx) · [PDF](hitechcloud-storage-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| New tenants wait for a bucket | The tenant job creates bucket and sub-user in one run |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Buckets; Sub-users; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/storage-laravel | This package: provider, facade, config file and commands |
| hitechcloud/storage-sdk | PHP client with 20 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-storage.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/storage-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-storage-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:storage:ping
php artisan hitechcloud:storage:endpoints
```

## Limits to plan for

- **Not a file client.** Uploads and downloads go through the S3 endpoint with an S3 library
- **Rotation cuts old keys.** Update every application before or right after you rotate the secret
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-storage-laravel-en.pdf)
