<?php

use Ahinest\LaravelSpanish\Console\CheckCommand;
use Ahinest\LaravelSpanish\Console\InstallCommand;
use Ahinest\LaravelSpanish\LaravelSpanishServiceProvider;
use Illuminate\Config\Repository;
use Illuminate\Filesystem\FilesystemServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Translation\TranslationServiceProvider;

require __DIR__.'/../vendor/autoload.php';

// Esta prueba se ejecuta después de composer install --no-dev, fuera de PHPUnit.
if (class_exists(Orchestra\Testbench\TestCase::class) || class_exists(PHPUnit\Framework\TestCase::class)) {
    throw new RuntimeException('La prueba requiere una instalación sin dependencias de desarrollo.');
}

// Arrancamos los proveedores necesarios sin depender de una aplicación de Testbench.
$app = new Application(dirname(__DIR__));
$app->instance('config', new Repository(['app' => ['locale' => 'es', 'fallback_locale' => 'en']]));
$app->register(FilesystemServiceProvider::class);
$app->register(TranslationServiceProvider::class);
$app->register(LaravelSpanishServiceProvider::class);
$app->boot();

if (! class_exists(CheckCommand::class) || ! class_exists(InstallCommand::class)) {
    throw new RuntimeException('No se pudieron cargar los comandos.');
}

if (__('auth.password') !== 'La contraseña es incorrecta.' || __('spanish::common.welcome') !== 'Bienvenido') {
    throw new RuntimeException('No se pudieron resolver las traducciones sin dependencias de desarrollo.');
}

echo "Instalación sin dependencias de desarrollo verificada.\n";
