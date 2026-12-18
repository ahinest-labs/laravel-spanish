# Laravel Spanish

[![Laravel 10.x](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com/docs/10.x)
[![Laravel 11.x](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com/docs/11.x)
[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/docs/12.x)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com/docs/13.x)

[![CI](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml)
[![Última versión estable](https://img.shields.io/packagist/v/ahinest/laravel-spanish)](https://packagist.org/packages/ahinest/laravel-spanish)
[![Descargas totales](https://img.shields.io/packagist/dt/ahinest/laravel-spanish)](https://packagist.org/packages/ahinest/laravel-spanish)
[![Licencia](https://img.shields.io/github/license/ahinest-labs/laravel-spanish)](https://github.com/ahinest-labs/laravel-spanish/blob/main/LICENSE)

## Guía de uso

[![English](https://img.shields.io/badge/lang-en-red.svg)](README.md)
[![Español](https://img.shields.io/badge/lang-es-yellow.svg)](README.es.md)

Traducciones en español neutro para Laravel. Incluye mensajes de autenticación, paginación, restablecimiento de contraseñas y validación, además de catálogos para operaciones empresariales y estados HTTP.

## Características

- Usa las traducciones generales y los textos literales sin publicar archivos.
- Personaliza claves individuales y conserva los demás mensajes del paquete.
- Consulta diez catálogos empresariales con el prefijo `spanish::`.
- Publica archivos o comprueba la cobertura de las traducciones generales con [Artisan](#comandos-artisan).

## Requisitos y compatibilidad

Composer admite PHP `^8.1` e `illuminate/support` de las ramas 10, 11, 12 y 13. El paquete no exige extensiones adicionales a las de sus dependencias. El mínimo efectivo de PHP depende de [la versión de Laravel](https://laravel.com/docs/13.x/releases) y de las demás dependencias de la aplicación.

| Laravel | PHP mínimo de Laravel | PHP probado localmente en Linux | PHP verificado en la ejecución de CI de v1.0.0 |
| --- | --- | --- | --- |
| 10.x | 8.1 | 8.1, 8.2, 8.3 | 8.1, 8.3 |
| 11.x | 8.2 | 8.2, 8.3, 8.4 | 8.2, 8.3 |
| 12.x | 8.2 | 8.2, 8.3, 8.4, 8.5 | 8.2, 8.3 |
| 13.x | 8.3 | 8.3, 8.4, 8.5 | 8.3 |

Composer puede admitir otras combinaciones. Los [resultados en Linux](#integración-continua-en-linux) distinguen las 13 ejecuciones locales de las siete combinaciones históricas de GitHub Actions. Consulta también los [resultados en Windows](#pruebas-locales-en-windows) y los [avisos de seguridad](#seguridad).

## Instalación

Con el repositorio del paquete disponible en Composer, ejecuta lo siguiente desde la aplicación.

```sh
composer require ahinest/laravel-spanish
```

Laravel descubre automáticamente `Ahinest\LaravelSpanish\LaravelSpanishServiceProvider`. Si desactivaste el descubrimiento del paquete, registra el proveedor manualmente en la aplicación.

## Configuración

Para utilizar español como idioma predeterminado, configura `locale` en `config/app.php`. Si la aplicación lee la variable `APP_LOCALE`, basta con definirla en `.env`.

```dotenv
APP_LOCALE=es
```

El paquete respeta `locale` y `fallback_locale` de la aplicación. La opción `spanish.auto_load` está activa de forma predeterminada.

Para desactivar la carga automática, establece `SPANISH_AUTO_LOAD=false` en `.env` o define `'auto_load' => false` en `config/spanish.php`. El namespace `spanish` sigue disponible, por ejemplo, con `__('spanish::auth.password', [], 'es')`. Laravel seguirá leyendo los archivos que ya existan en la aplicación.

Si usas configuración en caché, ejecuta `php artisan config:cache` después de cambiarla.

## Uso y ejemplos

### Traducciones generales

Con el idioma `es` y la carga automática activa, Laravel puede resolver `auth`, `pagination`, `passwords`, `validation` y los textos de `es.json` sin publicar archivos. Los ejemplos muestran los mensajes predeterminados.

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

### Operaciones empresariales

Estos catálogos se consultan exclusivamente con el prefijo `spanish::`. Usa `common` para las operaciones que comparten varios tipos de recursos. El parámetro `resource` recibe el nombre con su artículo, por ejemplo, `la cuenta` o `el producto`.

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

| Catálogo | Uso | Ejemplo de clave | Parámetros |
| --- | --- | --- | --- |
| `common` | Operaciones compartidas | `in_use` | `resource` |
| `users` | Cuenta y verificación de correo | `account_activated` | `user` |
| `roles` | Asignación de roles | `assigned` | `role`, `user` |
| `permissions` | Concesión y revocación de permisos | `granted` | `permission`, `recipient` |
| `organizations` | Invitaciones y miembros | `already_member` | `user`, `organization` |
| `products` | Códigos, publicación y categorías | `code_in_use` | `code` |
| `inventory` | Movimientos y existencias | `insufficient_stock` | `product`, `available` |
| `orders` | Artículos y seguimiento de pedidos | `confirmed` | `order` |
| `integrations` | Conexión y sincronización con servicios externos | `sync_failed` | `service` |

### Mensajes de estado HTTP

El catálogo `responses` proporciona textos independientes del envío de la respuesta. La aplicación elige la clave y el código HTTP. El texto de 204 puede usarse en una notificación local. La respuesta HTTP 204 debe enviarse sin cuerpo.

```php
__('spanish::responses.forbidden', [], 'es');
// No tienes permiso para realizar esta acción.
```

| Estado | Clave | Estado | Clave |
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

## Personalización parcial

Para cada clave en español tiene prioridad el texto de la aplicación. Si falta, se utiliza el del paquete. Las demás claves siguen las reglas habituales de Laravel, incluido el idioma de respaldo cuando corresponda.

Puedes crear solo los archivos que necesites en la ruta que devuelve `lang_path()`. Por ejemplo, este contenido de `es/validation.php` cambia únicamente el mínimo de caracteres de una cadena.

```php
<?php

return [
    'min' => [
        'string' => 'Usa al menos :min caracteres para :attribute.',
    ],
];
```

Las reglas `min.numeric`, `min.file` y `min.array` conservan sus mensajes. También puedes añadir claves propias. Para cambiar un texto literal, añade su clave original a `es.json`.

```json
{
    "Go to page :page": "Página :page"
}
```

Para personalizar el saludo `spanish::common.welcome`, por ejemplo, define la clave `welcome` en `vendor/spanish/es/common.php` dentro de la ruta de idiomas. El resto de las claves seguirá disponible.

## Comandos Artisan

La publicación es opcional. Todos los destinos indicados son relativos a `lang_path()`.

| Comando | Resultado |
| --- | --- |
| `php artisan spanish:install` | Copia los cuatro archivos PHP en `es/` y el archivo `es.json` en la raíz de idiomas. |
| `php artisan spanish:install --business` | También copia los diez catálogos empresariales en `vendor/spanish/es/`. |
| `php artisan spanish:install --force` | Reemplaza los archivos generales, incluidas las personalizaciones locales. |
| `php artisan spanish:install --business --force` | Reemplaza tanto los archivos generales como los empresariales. |
| `php artisan spanish:check` | Comprueba los mensajes en español y sus parámetros en los grupos generales y en `es.json` sin modificar archivos. |

Sin `--force`, puedes repetir la instalación y conservar los archivos existentes. El comando indica cuáles publicó, conservó u omitió. **Con `--force` se reemplaza el archivo completo.** Si solo necesitas cambiar algunas claves, conviene mantener un archivo parcial para recibir las demás actualizaciones del paquete.

Para publicar, la aplicación necesita permisos de escritura en los destinos. Si una escritura falla sin `--force`, el instalador intenta retirar solo el archivo incompleto que acaba de crear. Continúa con los demás archivos y devuelve `1` si hubo errores o `0` si la publicación terminó sin errores. Con `--force` rechaza los enlaces simbólicos de destino.

`spanish:check` requiere una aplicación Laravel con `laravel/framework` instalado mediante Composer. El comando lee los catálogos originales en inglés de esa dependencia para comprobar los cuatro grupos PHP. Para el JSON usa los textos literales del paquete como referencia.

La comprobación utiliza los mensajes disponibles en español sin recurrir al idioma de respaldo. Devuelve `0` si están completos y `1` si hay errores de lectura, mensajes ausentes o vacíos, o parámetros distintos. El orden de los parámetros puede variar, pero debe conservarse el número de apariciones. Las claves adicionales se informan sin provocar un fallo.

## Arquitectura

`Catalogs` define la ruta de las traducciones y los grupos que comparten el proveedor y los comandos. `LaravelSpanishServiceProvider` registra el namespace `spanish` y configura la carga general al resolver el traductor. Así los textos JSON están disponibles incluso si otro proveedor consulta el traductor antes de `boot()`. El proveedor registra los comandos únicamente en consola.

## Pruebas de desarrollo

Para ejecutar las pruebas desde la raíz del paquete, instala las dependencias de desarrollo y ejecuta la suite.

```sh
composer install
composer validate --strict
composer test
```

`composer test` ejecuta `testbench package:discover` y PHPUnit. La matriz de [GitHub Actions](.github/workflows/tests.yml) también ejecuta `composer install --no-dev` y `php tests/production.php` después de la suite para verificar el arranque sin Testbench ni PHPUnit.

### Pruebas locales en Windows

La suite completa pasó en las seis combinaciones siguientes.

| Laravel | PHP | Testbench | PHPUnit | Pruebas | Aserciones |
| --- | --- | --- | --- | ---: | ---: |
| 10.50.5 | 8.3.37 | 8.41.0 | 10.5.67 | 25 | 1141 |
| 11.57.2 | 8.2.28 | 9.20.0 | 11.5.58 | 25 | 1161 |
| 11.57.2 | 8.3.37 | 9.20.0 | 11.5.58 | 25 | 1161 |
| 12.77.0 | 8.2.28 | 10.14.0 | 11.5.58 | 25 | 1177 |
| 12.77.0 | 8.3.37 | 10.14.0 | 12.5.48 | 25 | 1177 |
| 13.47.0 | 8.3.37 | 11.4.0 | 12.5.48 | 25 | 1185 |

El número de aserciones varía porque la suite compara los mensajes con el catálogo de cada versión de Laravel. También se comprobó la integración en cuatro aplicaciones sin dependencias de desarrollo, una por rama de Laravel, con PHP 8.3.37.

### Integración continua en Linux

El [workflow](.github/workflows/tests.yml) comprueba las versiones instaladas de PHP, Laravel, Orchestra Testbench y PHPUnit, ejecuta `composer check-platform-reqs` y audita el lock antes de ejecutar la suite.

Las 13 combinaciones pasaron localmente en contenedores Linux con intérpretes PHP reales. Cada una ejecutó 25 pruebas y verificó el arranque tras `composer install --no-dev`. Las aserciones se indican por combinación.

| Laravel | PHP | Testbench | PHPUnit | Aserciones |
| --- | --- | --- | --- | ---: |
| 10.50.5 | 8.1.34, 8.2.37, 8.3.38 | 8.41.1 | 10.5.67 | 1141 |
| 11.57.2 | 8.2.37, 8.3.38, 8.4.29 | 9.20.1 | 11.5.58 | 1161 |
| 12.77.0 | 8.2.37 | 10.14.1 | 11.5.58 | 1177 |
| 12.77.0 | 8.3.38, 8.4.29, 8.5.14 | 10.14.1 | 12.5.50 | 1177 |
| 13.48.0 | 8.3.38, 8.4.29, 8.5.14 | 11.4.1 | 12.5.50 | 1185 |

Para v1.0.0, las siete combinaciones originales pasaron las pruebas en Ubuntu 24.04 en la [ejecución de GitHub Actions](https://github.com/ahinest-labs/laravel-spanish/actions/runs/49601706380) del commit [`bfcc504`](https://github.com/ahinest-labs/laravel-spanish/commit/bfcc5048e4e1e3758772c01d76cd1fe3494e89e1). La combinación de Laravel 10 con PHP 8.1 se verificó únicamente en Linux.

### Evaluación independiente de PHPUnit 13

La restricción de desarrollo `^13.0` está permitida. [PHPUnit 13](https://phpunit.de/supported-versions.html) requiere PHP 8.4 o superior. Con PHP 8.4.29 y 8.5.14 pasaron las 25 pruebas y la comprobación sin dependencias de desarrollo en ambas combinaciones de herramientas.

| Laravel | Testbench | PHPUnit | Aserciones por intérprete |
| --- | --- | --- | ---: |
| 12.77.0 | 10.14.1 | 13.1.14 | 1177 |
| 13.48.0 | 11.4.1 | 13.4.8 | 1223 |

Las versiones instaladas de `orchestra/testbench-core` (10.17.2 y 11.7.1) excluyen PHPUnit a partir de 13.2 y 13.5, respectivamente. En Laravel 11 con PHP 8.4.29, Composer rechazó PHPUnit 13 porque Testbench 9 no lo admite. La suite no llegó a ejecutarse en ese intento. PHPUnit 13 queda fuera de las 13 filas de CI.

## Seguridad

El 2026-12-18, `composer audit --locked` no detectó avisos en los entornos probados de Laravel 12 y 13. Los entornos de Laravel 10.50.5 y 11.57.2 registraron 35 avisos de `laravel/framework` cada uno. Laravel 10 registró además dos de `nesbot/carbon` 2.73.0 (`CVE-2026-140253` y `CVE-2026-141398`).

El [workflow](.github/workflows/tests.yml) permite únicamente los identificadores PKSA enumerados al resolver las dependencias de las filas afectadas de Laravel 10 y 11. La auditoría mantiene visibles esos avisos y rechaza los inesperados. Superar las pruebas no resuelve estas vulnerabilidades. Mantén las excepciones fuera de producción y audita el lock de tu aplicación.

## Historial de cambios

[Historial de versiones](CHANGELOG.es.md)

## Licencia

Las traducciones de `auth.php`, `pagination.php`, `passwords.php`, `validation.php` y `es.json` se basan en los mensajes originales de [Laravel](https://github.com/laravel/framework). El [archivo de licencia MIT](LICENSE) incluye la atribución a Taylor Otwell por esos recursos y a Ahinest por el paquete.
