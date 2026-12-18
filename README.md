# Laravel Spanish

[![Laravel 10.x](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com/docs/10.x)
[![Laravel 11.x](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com/docs/11.x)
[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/docs/12.x)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com/docs/13.x)

[![CI](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml)
[![Latest stable version](https://img.shields.io/packagist/v/ahinest/laravel-spanish)](https://packagist.org/packages/ahinest/laravel-spanish)
[![Total downloads](https://img.shields.io/packagist/dt/ahinest/laravel-spanish)](https://packagist.org/packages/ahinest/laravel-spanish)
[![License](https://img.shields.io/github/license/ahinest-labs/laravel-spanish)](https://github.com/ahinest-labs/laravel-spanish/blob/main/LICENSE)

## User guide

[![English](https://img.shields.io/badge/lang-en-red.svg)](README.md)
[![Español](https://img.shields.io/badge/lang-es-yellow.svg)](README.es.md)

Laravel Spanish provides neutral Spanish translations for authentication, pagination, password resets and validation in Laravel, along with catalogs for business operations and HTTP status messages.

## Features

- Use general translations and literal strings without publishing files.
- Override individual keys while keeping the remaining package messages.
- Access ten business catalogs through the `spanish::` prefix.
- Publish files or check general translation coverage with [Artisan](#artisan-commands).

## Requirements and compatibility

The package requires PHP `^8.1` and `illuminate/support` 10, 11, 12 or 13. It requires no PHP extensions beyond those required by its dependencies. The effective PHP minimum depends on [the Laravel version](https://laravel.com/docs/13.x/releases) and the application’s other dependencies.

| Laravel | Minimum PHP for Laravel | PHP tested locally on Linux | PHP verified in the v1.0.0 CI run |
| --- | --- | --- | --- |
| 10.x | 8.1 | 8.1, 8.2, 8.3 | 8.1, 8.3 |
| 11.x | 8.2 | 8.2, 8.3, 8.4 | 8.2, 8.3 |
| 12.x | 8.2 | 8.2, 8.3, 8.4, 8.5 | 8.2, 8.3 |
| 13.x | 8.3 | 8.3, 8.4, 8.5 | 8.3 |

Composer may allow other combinations. The [Linux results](#continuous-integration-on-linux) distinguish the 13 local runs from the seven historical GitHub Actions jobs. See also the [Windows results](#local-tests-on-windows) and [security advisories](#security).

## Installation

With the package repository available to Composer, run the following command from your application directory.

```sh
composer require ahinest/laravel-spanish
```

Laravel automatically discovers `Ahinest\LaravelSpanish\LaravelSpanishServiceProvider`. If you disabled package discovery, register the provider manually in your application.

## Configuration

To use Spanish as the default language, set `locale` in `config/app.php`. If your application reads `APP_LOCALE`, you can set it in `.env`.

```dotenv
APP_LOCALE=es
```

The package respects the application’s `locale` and `fallback_locale`. The `spanish.auto_load` option is enabled by default.

To disable automatic loading, set `SPANISH_AUTO_LOAD=false` in `.env` or set `'auto_load' => false` in `config/spanish.php`. The `spanish` namespace remains available, for example through `__('spanish::auth.password', [], 'es')`. Laravel continues to read existing application files.

If your application caches configuration, run `php artisan config:cache` after making changes.

## Usage and examples

### General translations

With the locale set to `es` and automatic loading enabled, Laravel can resolve `auth`, `pagination`, `passwords`, `validation` and the strings in `es.json` without publishing files. These examples show the default messages.

```php
__('auth.password');
// La contraseña es incorrecta.

__('Go to page :page', ['page' => 3]);
// Ir a la página 3

validator([], ['nombre' => 'required'])->errors()->first('nombre');
// El campo nombre es obligatorio.

__('pagination.next', [], 'es');
// Siguiente &raquo;
```

### Business operations

These catalogs are available exclusively through the `spanish::` prefix. Use `common` for operations shared by multiple resource types. Pass the name with its article as the `resource` parameter, for example `la cuenta` or `el producto`.

```php
__('spanish::common.updated', ['resource' => 'la cuenta'], 'es');
// Se actualizó la cuenta.

__('spanish::roles.assigned', ['user' => 'Ana', 'role' => 'Editor'], 'es');
// Se asignó el rol «Editor» a Ana.

__('spanish::inventory.stock_adjusted', [
    'product' => 'Papel',
    'previous' => 12,
    'current' => 8,
], 'es');
// Las existencias de «Papel» pasaron de 12 a 8.

__('spanish::orders.status_changed', [
    'order' => 'A-42',
    'previous' => 'Pendiente',
    'current' => 'Confirmado',
], 'es');
// El pedido A-42 pasó de «Pendiente» a «Confirmado».
```

| Catalog | Purpose | Example key | Parameters |
| --- | --- | --- | --- |
| `common` | Shared operations | `in_use` | `resource` |
| `users` | Accounts and email verification | `account_activated` | `user` |
| `roles` | Role assignment | `assigned` | `role`, `user` |
| `permissions` | Granting and revoking permissions | `granted` | `permission`, `recipient` |
| `organizations` | Invitations and membership | `already_member` | `user`, `organization` |
| `products` | Codes, publishing and categories | `code_in_use` | `code` |
| `inventory` | Stock movements and levels | `insufficient_stock` | `product`, `available` |
| `orders` | Order items and tracking | `confirmed` | `order` |
| `integrations` | Connecting and syncing with external services | `sync_failed` | `service` |

### HTTP status messages

The `responses` catalog provides text only. The application chooses the key and HTTP status code and sends the response. You can use the message for 204 in a local notification. An HTTP 204 response must have no body.

```php
__('spanish::responses.forbidden', [], 'es');
// No tienes permiso para realizar esta acción.
```

| Status | Key | Status | Key |
| --- | --- | --- | --- |
| 200 | `ok` | 409 | `conflict` |
| 201 | `created` | 415 | `unsupported_media_type` |
| 202 | `accepted` | 422 | `unprocessable_entity` |
| 204 | `no_content` | 429 | `too_many_requests` |
| 400 | `bad_request` | 500 | `internal_server_error` |
| 401 | `unauthorized` | 502 | `bad_gateway` |
| 403 | `forbidden` | 503 | `service_unavailable` |
| 404 | `not_found` | 504 | `gateway_timeout` |
| 405 | `method_not_allowed` | | |

## Partial overrides

For each Spanish key, the application’s translation takes precedence. If the key is missing, Laravel uses the package translation. Other keys follow Laravel’s usual rules, including the fallback locale where applicable.

Create only the files you need under the directory returned by `lang_path()`. For example, put the following in `es/validation.php` to change only the message for the minimum length of a string.

```php
<?php

return [
    'min' => [
        'string' => 'Usa al menos :min caracteres para :attribute.',
    ],
];
```

The `min.numeric`, `min.file` and `min.array` rules retain their messages. You can also add your own keys. To override a literal string, add its original key to `es.json`.

```json
{
    "Go to page :page": "Página :page"
}
```

To customize the `spanish::common.welcome` greeting, define the `welcome` key in `vendor/spanish/es/common.php` under the language directory. All other keys remain available.

## Artisan commands

Publishing is optional. All destinations are relative to `lang_path()`.

| Command | Result |
| --- | --- |
| `php artisan spanish:install` | Copies the four PHP files to `es/` and `es.json` to the root of the language directory. |
| `php artisan spanish:install --business` | Also copies the ten business catalogs to `vendor/spanish/es/`. |
| `php artisan spanish:install --force` | Replaces the general translation files, including local customizations. |
| `php artisan spanish:install --business --force` | Replaces both general and business translation files. |
| `php artisan spanish:check` | Checks the available Spanish messages and parameters in the general groups and `es.json` without modifying files. |

Without `--force`, you can repeat the installation and keep existing files. The command reports which files it published, preserved or skipped. **Using `--force` replaces each entire file.** If you only need to change a few keys, keep a partial file to receive package updates for the remaining keys.

Publishing requires write access to the destinations. If a write fails without `--force`, the installer attempts to remove only the incomplete file it just created. It continues with the remaining files and returns `1` if any errors occurred or `0` on success. With `--force`, it rejects symbolic links at the destination.

`spanish:check` requires a Laravel application with `laravel/framework` installed through Composer. The command checks the four PHP groups against that dependency’s original English catalogs. For JSON, it uses the package’s literal strings as the reference.

The check uses the available Spanish messages without consulting the fallback locale. It returns `0` for complete coverage and `1` for read errors, missing or empty messages, or mismatched parameters. Parameter order may vary, but the number of occurrences must match. The command reports extra keys without failing.

## Architecture

`Catalogs` defines the translation path and groups shared by the provider and commands. `LaravelSpanishServiceProvider` registers the `spanish` namespace and sets up general translations when Laravel resolves the translator. This makes JSON strings available even if another provider queries the translator before `boot()`. The provider registers commands only in the console.

## Development tests

From the package root, install the development dependencies and run the suite.

```sh
composer install
composer validate --strict
composer test
```

`composer test` runs `testbench package:discover` and PHPUnit. After the suite, the [GitHub Actions matrix](.github/workflows/tests.yml) also runs `composer install --no-dev` and `php tests/production.php` to verify startup without Testbench or PHPUnit.

### Local tests on Windows

The full suite passed on the following six combinations.

| Laravel | PHP | Testbench | PHPUnit | Tests | Assertions |
| --- | --- | --- | --- | ---: | ---: |
| 10.50.5 | 8.3.37 | 8.41.0 | 10.5.67 | 25 | 1141 |
| 11.57.2 | 8.2.28 | 9.20.0 | 11.5.58 | 25 | 1161 |
| 11.57.2 | 8.3.37 | 9.20.0 | 11.5.58 | 25 | 1161 |
| 12.77.0 | 8.2.28 | 10.14.0 | 11.5.58 | 25 | 1177 |
| 12.77.0 | 8.3.37 | 10.14.0 | 12.5.48 | 25 | 1177 |
| 13.47.0 | 8.3.37 | 11.4.0 | 12.5.48 | 25 | 1185 |

Assertion counts vary because the suite compares the messages against each Laravel version’s catalog. Integration was also verified with PHP 8.3.37 in four applications without development dependencies, one per Laravel major version.

### Continuous integration on Linux

The [workflow](.github/workflows/tests.yml) checks the installed versions of PHP, Laravel, Orchestra Testbench and PHPUnit, runs `composer check-platform-reqs` and audits the lock before running the suite.

All 13 combinations passed locally in Linux containers with real PHP interpreters. Each ran 25 tests and verified startup after `composer install --no-dev`. Assertion counts are per combination.

| Laravel | PHP | Testbench | PHPUnit | Assertions |
| --- | --- | --- | --- | ---: |
| 10.50.5 | 8.1.34, 8.2.37, 8.3.38 | 8.41.1 | 10.5.67 | 1141 |
| 11.57.2 | 8.2.37, 8.3.38, 8.4.29 | 9.20.1 | 11.5.58 | 1161 |
| 12.77.0 | 8.2.37 | 10.14.1 | 11.5.58 | 1177 |
| 12.77.0 | 8.3.38, 8.4.29, 8.5.14 | 10.14.1 | 12.5.50 | 1177 |
| 13.48.0 | 8.3.38, 8.4.29, 8.5.14 | 11.4.1 | 12.5.50 | 1185 |

For v1.0.0, all seven combinations passed in the original [GitHub Actions run](https://github.com/ahinest-labs/laravel-spanish/actions/runs/49601706380) on Ubuntu 24.04 for commit [`bfcc504`](https://github.com/ahinest-labs/laravel-spanish/commit/bfcc5048e4e1e3758772c01d76cd1fe3494e89e1). Laravel 10 with PHP 8.1 was verified only on Linux.

### Separate PHPUnit 13 evaluation

The development requirements allow `^13.0`. [PHPUnit 13](https://phpunit.de/supported-versions.html) requires PHP 8.4 or later. Both tool combinations passed all 25 tests and the check without development dependencies on PHP 8.4.29 and 8.5.14.

| Laravel | Testbench | PHPUnit | Assertions per interpreter |
| --- | --- | --- | ---: |
| 12.77.0 | 10.14.1 | 13.1.14 | 1177 |
| 13.48.0 | 11.4.1 | 13.4.8 | 1223 |

The installed versions of `orchestra/testbench-core` (10.17.2 and 11.7.1) exclude PHPUnit versions starting at 13.2 and 13.5, respectively. On Laravel 11 with PHP 8.4.29, Composer rejected PHPUnit 13 because Testbench 9 does not support it. The suite did not run in that attempt. PHPUnit 13 remains outside the 13 CI jobs.

## Security

On 2026-12-18, `composer audit --locked` reported no advisories in the tested Laravel 12 and 13 environments. The Laravel 10.50.5 and 11.57.2 environments each reported 35 advisories for `laravel/framework`. Laravel 10 also reported two for `nesbot/carbon` 2.73.0 (`CVE-2026-140253` and `CVE-2026-141398`).

The [workflow](.github/workflows/tests.yml) allows only the listed PKSA identifiers during dependency resolution in the affected Laravel 10 and 11 jobs. The audit still reports them and rejects unexpected advisories. Passing tests do not resolve these vulnerabilities. Keep these exceptions out of production and audit your application’s own lock file.

## Changelog

[Release history](CHANGELOG.md)

## License

The translations in `auth.php`, `pagination.php`, `passwords.php`, `validation.php` and `es.json` are based on the original [Laravel](https://github.com/laravel/framework) messages. The [MIT license file](LICENSE) credits Taylor Otwell for those resources and Ahinest for the package.
