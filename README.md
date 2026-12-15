# ahinest/laravel-spanish

[![Pruebas de compatibilidad](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/ahinest-labs/laravel-spanish/actions/workflows/tests.yml)

Traducciones en español neutro para Laravel. Incluye mensajes de autenticación, paginación, restablecimiento de contraseñas y validación, además de catálogos para operaciones empresariales y estados HTTP.

## Instalación

Con el repositorio del paquete disponible en Composer, ejecuta lo siguiente desde la aplicación.

```sh
composer require ahinest/laravel-spanish
```

Laravel descubre el proveedor automáticamente. Para utilizar español como idioma predeterminado, configura `locale` en `config/app.php`. Si la aplicación lee la variable `APP_LOCALE`, basta con definirla en `.env`.

```dotenv
APP_LOCALE=es
```

El paquete respeta el idioma y el idioma de respaldo de la aplicación. Si usas configuración en caché, ejecuta `php artisan config:cache` después de cambiarla.

## Traducciones generales

La carga automática está activa de forma predeterminada. Laravel puede resolver `auth`, `pagination`, `passwords`, `validation` y los textos de `es.json` sin publicar archivos.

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

Para desactivar la carga automática, establece `SPANISH_AUTO_LOAD=false` en `.env` o define `'auto_load' => false` en `config/spanish.php`. El namespace `spanish` sigue disponible, por ejemplo, con `__('spanish::auth.password', [], 'es')`. Laravel seguirá leyendo los archivos que ya existan en la aplicación.

### Personalización parcial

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

## Comandos Artisan

La publicación es opcional. Todos los destinos indicados son relativos a `lang_path()`.

| Comando | Resultado |
| --- | --- |
| `php artisan spanish:install` | Copia los cuatro archivos PHP en `es/` y el archivo `es.json` en la raíz de idiomas. |
| `php artisan spanish:install --business` | También copia los diez catálogos empresariales en `vendor/spanish/es/`. |
| `php artisan spanish:install --force` | Reemplaza los archivos generales, incluidas las personalizaciones locales. |
| `php artisan spanish:install --business --force` | Reemplaza tanto los archivos generales como los empresariales. |
| `php artisan spanish:check` | Comprueba los mensajes y parámetros disponibles en español sin modificar archivos. |

Sin `--force`, puedes repetir la instalación y conservar los archivos existentes. El comando indica cuáles publicó, conservó u omitió. **Con `--force` se reemplaza el archivo completo.** Si solo necesitas cambiar algunas claves, conviene mantener un archivo parcial para recibir las demás actualizaciones del paquete.

`spanish:check` requiere una aplicación Laravel con `laravel/framework` instalado mediante Composer. El comando lee los catálogos originales en inglés de esa dependencia para comprobar los cuatro grupos PHP. Para el JSON usa los textos literales del paquete como referencia.

La comprobación utiliza los mensajes disponibles en español sin recurrir al idioma de respaldo. Devuelve `0` si están completos y `1` si hay errores de lectura, mensajes ausentes o vacíos, o parámetros distintos. Las claves adicionales se informan sin provocar un fallo.

## Operaciones empresariales

Estos catálogos se consultan exclusivamente con el prefijo `spanish::`. Para personalizar el saludo `spanish::common.welcome`, por ejemplo, define la clave `welcome` en `vendor/spanish/es/common.php` dentro de la ruta de idiomas. El resto de las claves seguirá disponible.

Usa `common` para las operaciones que comparten varios tipos de recursos. El parámetro `resource` recibe el nombre con su artículo, por ejemplo, `la cuenta` o `el producto`.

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

## Mensajes de estado HTTP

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

## Compatibilidad

Composer admite PHP `^8.1` e `illuminate/support` de las ramas 10, 11, 12 y 13. El mínimo efectivo de PHP depende también de Laravel y del resto de las dependencias de la aplicación.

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

Las pruebas aisladas de Laravel 10 y 11 requirieron excepciones de Composer por avisos de seguridad de `laravel/framework` y, en Laravel 10, de `nesbot/carbon` 2. Estas excepciones se limitan a los entornos de prueba de esas versiones y mantienen los avisos de auditoría. No las apliques en producción.

### Integración continua en Linux

Las siete combinaciones de la matriz pasaron las pruebas en Ubuntu 24.04 en la [ejecución de GitHub Actions](https://github.com/ahinest-labs/laravel-spanish/actions/runs/49601706380) del commit [`bfcc504`](https://github.com/ahinest-labs/laravel-spanish/commit/bfcc5048e4e1e3758772c01d76cd1fe3494e89e1). La combinación de Laravel 10 con PHP 8.1 se verificó únicamente en Linux.

| Laravel | Versiones de PHP verificadas |
| --- | --- |
| 10 | 8.1 y 8.3 |
| 11 | 8.2 y 8.3 |
| 12 | 8.2 y 8.3 |
| 13 | 8.3 |

## Pruebas de desarrollo

Para ejecutar las pruebas desde la raíz del paquete, instala las dependencias de desarrollo y ejecuta la suite.

```sh
composer install
composer validate --strict
composer test
```

## Licencia

Las traducciones de `auth.php`, `pagination.php`, `passwords.php`, `validation.php` y `es.json` se basan en los mensajes originales de [Laravel](https://github.com/laravel/framework). El [archivo de licencia MIT](LICENSE) incluye la atribución a Taylor Otwell por esos recursos y a Ahinest por el paquete.
