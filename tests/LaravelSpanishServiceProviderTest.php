<?php

namespace Ahinest\LaravelSpanish\Tests;

use Ahinest\LaravelSpanish\LaravelSpanishServiceProvider;
use Illuminate\Foundation\PackageManifest;
use Orchestra\Testbench\TestCase;

/**
 * Verifica la integración del paquete en la aplicación de Testbench.
 *
 * - testProviderIsDiscovered() comprueba el descubrimiento y la carga del proveedor.
 * - testTranslationNamespaceIsRegistered() comprueba la ruta asociada a spanish.
 * - testSpanishTranslationIsResolved() comprueba el texto de la clave de prueba.
 */
final class LaravelSpanishServiceProviderTest extends TestCase
{
    /** Permite que Testbench cargue los proveedores del manifiesto de Laravel. */
    protected $enablesPackageDiscoveries = true;

    /**
     * Confirma que Laravel descubre y carga el proveedor sin registro manual.
     */
    public function testProviderIsDiscovered(): void
    {
        // Verificamos tanto el resultado del descubrimiento como su efecto al arrancar Laravel.
        $providers = $this->app->make(PackageManifest::class)->providers();

        $this->assertContains(LaravelSpanishServiceProvider::class, $providers);
        $this->assertTrue($this->app->providerIsLoaded(LaravelSpanishServiceProvider::class));
    }

    /**
     * Confirma que el cargador asocia el namespace al directorio de recursos del paquete.
     */
    public function testTranslationNamespaceIsRegistered(): void
    {
        // Resolvemos el traductor para que Laravel ejecute el registro diferido de recursos.
        $namespaces = $this->app->make('translator')->getLoader()->namespaces();

        $this->assertArrayHasKey('spanish', $namespaces);
        $this->assertSame(realpath(__DIR__.'/../resources/lang'), realpath($namespaces['spanish']));
    }

    /**
     * Verifica el contenido de la traducción de prueba en español.
     */
    public function testSpanishTranslationIsResolved(): void
    {
        // Desactivamos el idioma de respaldo para exigir que el texto provenga de es.
        $translation = $this->app->make('translator')->get('spanish::common.welcome', [], 'es', false);

        $this->assertSame('Bienvenido', $translation);
    }
}
