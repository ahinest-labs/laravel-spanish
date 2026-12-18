# Laravel Spanish — Historial de cambios

[English](CHANGELOG.md) | [Español](CHANGELOG.es.md)

## 1.0.0 - 2026-12-15

Primera versión estable de `ahinest/laravel-spanish`.

### Novedades

- Descubrimiento automático de `LaravelSpanishServiceProvider` y registro del namespace de traducciones `spanish`.
- Mensajes de autenticación, paginación, restablecimiento de contraseñas y validación en español, incluidas las reglas `array_keys` y `base64`.
- Operaciones compartidas de creación, actualización, eliminación, restauración y búsqueda en `common`, que conserva el saludo `spanish::common.welcome`.
- Mensajes parametrizados para usuarios, roles, permisos, organizaciones, productos, inventario, pedidos e integraciones.
- Textos para 17 estados HTTP en `spanish::responses`.
- Carga automática de los cuatro grupos generales y de `es.json` con prioridad para las personalizaciones de la aplicación.
- Opción `spanish.auto_load` para desactivar la carga general y conservar el namespace `spanish`.
- Comandos `spanish:install` y `spanish:check` para publicar archivos de forma opcional y verificar la cobertura de los mensajes y sus parámetros.
- Pruebas del validador nativo, personalizaciones parciales, configuración en caché y publicación con y sin reemplazo.
- Pruebas de integración para el descubrimiento del proveedor, la resolución de mensajes y la conservación de las claves y los parámetros de Laravel.
- Comprobaciones de claves duplicadas, mensajes vacíos y aislamiento de los catálogos empresariales.
- Pruebas de resolución anticipada del traductor, convivencia con otros catálogos, recuperación de publicaciones interrumpidas e instalación sin dependencias de desarrollo.
- Matriz de compatibilidad con Laravel 10 a 13 en GitHub Actions.

### Correcciones

- El proveedor registra las traducciones al resolver el traductor para que las consultas previas al arranque no dejen fuera los mensajes JSON.
- Si falla una publicación sin `--force`, el instalador retira el archivo incompleto que acaba de crear y conserva los archivos preexistentes.

### Compatibilidad verificada

- En Windows pasaron las 25 pruebas con PHP 8.3.37 en Laravel 10.50.5, 11.57.2, 12.77.0 y 13.47.0, y con PHP 8.2.28 en Laravel 11.57.2 y 12.77.0.
- En las cuatro ramas se comprobó el uso sin dependencias de desarrollo, con personalizaciones parciales, publicación opcional y configuración en caché.
- En Linux pasaron las siete combinaciones de [GitHub Actions](https://github.com/ahinest-labs/laravel-spanish/actions/runs/49601706380), incluida Laravel 10 con PHP 8.1.
