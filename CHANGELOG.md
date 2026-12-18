# Laravel Spanish — Changelog

[English](CHANGELOG.md) | [Español](CHANGELOG.es.md)

## 1.0.1 - 2026-12-18

### Changed

- Expanded the CI matrix from seven to 13 combinations covering Laravel 10 through 13 and PHP 8.1 through 8.5. Each job checks installed versions, platform requirements, the test suite and startup without development dependencies.
- All 13 combinations passed locally on Linux. A separate PHPUnit 13 evaluation passed on Laravel 12 and 13 with PHP 8.4 and 8.5. Testbench 9 prevents Composer from resolving PHPUnit 13 with Laravel 11.

### Security

- CI audits each job’s lock file and rejects unexpected advisories. Exceptions for Laravel 10 and 11 are limited to 35 `laravel/framework` advisory IDs and, on Laravel 10 only, two `nesbot/carbon` IDs. The audit still reports them.
- Composer constraints remain unchanged. Each application must audit its own dependency resolution.

## 1.0.0 - 2026-12-15

First stable release of `ahinest/laravel-spanish`.

### Added

- Automatic discovery of `LaravelSpanishServiceProvider` and registration of the `spanish` translation namespace.
- Spanish messages for authentication, pagination, password resets and validation, including the `array_keys` and `base64` rules.
- Shared messages for creating, updating, deleting, restoring and finding resources in `common`, which retains the `spanish::common.welcome` greeting.
- Parameterized messages for users, roles, permissions, organizations, products, inventory, orders and integrations.
- Messages for 17 HTTP status codes in `spanish::responses`.
- Automatic loading of the four general translation groups and `es.json`, with application overrides taking precedence.
- The `spanish.auto_load` option to disable automatic loading of general translations while keeping the `spanish` namespace available.
- The `spanish:install` and `spanish:check` commands for optional file publishing and verification of message coverage and parameters.
- Tests for Laravel’s native validator, partial overrides, cached configuration and publishing with and without file replacement.
- Integration tests for service provider discovery, message resolution and preservation of Laravel’s keys and parameters.
- Checks for duplicate keys, empty messages and isolation of business catalogs.
- Tests for early translator resolution, coexistence with other catalogs, recovery from interrupted publishing and installation without development dependencies.
- A GitHub Actions compatibility matrix for Laravel 10 through 13.

### Fixed

- The provider registers translations when Laravel resolves the translator so that lookups before boot do not miss JSON messages.
- If publishing fails without `--force`, the installer removes the incomplete file it just created and preserves existing files.

### Verified compatibility

- On Windows, all 25 tests passed with PHP 8.3.37 on Laravel 10.50.5, 11.57.2, 12.77.0 and 13.47.0, and with PHP 8.2.28 on Laravel 11.57.2 and 12.77.0.
- All four Laravel versions were verified without development dependencies, including partial overrides, optional publishing and cached configuration.
- On Linux, all seven [GitHub Actions](https://github.com/ahinest-labs/laravel-spanish/actions/runs/49601706380) combinations passed, including Laravel 10 with PHP 8.1.
