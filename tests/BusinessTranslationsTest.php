<?php

namespace Ahinest\LaravelSpanish\Tests;

use Orchestra\Testbench\TestCase;
use PhpToken;

/**
 * Verifica los catálogos de operaciones compartidas y mensajes empresariales.
 *
 * - testCatalogsResolveOnlyWithinNamespace() comprueba el contenido y su aislamiento.
 * - testHttpStatusMessages() verifica las claves de los estados HTTP previstos.
 * - testParameterReplacement() comprueba el orden y la sustitución de los parámetros.
 * - testCatalogKeysAreUnique() detecta claves que PHP sobrescribiría al cargar los archivos.
 */
final class BusinessTranslationsTest extends TestCase
{
    /** Permite que Testbench descubra el proveedor a través de Composer. */
    protected $enablesPackageDiscoveries = true;

    /**
     * Comprueba que cada mensaje tenga texto y se resuelva únicamente bajo spanish.
     */
    public function testCatalogsResolveOnlyWithinNamespace(): void
    {
        $translator = $this->app['translator'];
        $groups = [
            'common', 'responses', 'users', 'roles', 'permissions',
            'organizations', 'products', 'inventory', 'orders', 'integrations',
        ];

        // Comparamos cada clave con su archivo para detectar grupos ausentes o mal registrados.
        foreach ($groups as $group) {
            $messages = require __DIR__."/../resources/lang/es/$group.php";
            $this->assertNotEmpty($messages, $group);

            foreach ($messages as $key => $message) {
                $path = "$group.$key";
                $this->assertMatchesRegularExpression('/\S/u', $message, $path);
                $this->assertSame($message, $translator->get("spanish::$path", [], 'es', false), $path);

                // Sin el namespace ni el idioma de respaldo, Laravel debe devolver la clave.
                $this->assertSame($path, $translator->get($path, [], 'es', false), $path);
            }
        }
    }

    /**
     * Verifica que cada estado tenga una clave descriptiva disponible.
     */
    public function testHttpStatusMessages(): void
    {
        // La correspondencia se comprueba aquí sin introducir un servicio de respuestas.
        $keys = [
            200 => 'ok',
            201 => 'created',
            202 => 'accepted',
            204 => 'no_content',
            400 => 'bad_request',
            401 => 'unauthorized',
            403 => 'forbidden',
            404 => 'not_found',
            405 => 'method_not_allowed',
            409 => 'conflict',
            415 => 'unsupported_media_type',
            422 => 'unprocessable_entity',
            429 => 'too_many_requests',
            500 => 'internal_server_error',
            502 => 'bad_gateway',
            503 => 'service_unavailable',
            504 => 'gateway_timeout',
        ];

        $messages = $this->app['translator']->get('spanish::responses', [], 'es', false);
        foreach ($keys as $status => $key) {
            $this->assertArrayHasKey($key, $messages, "HTTP $status");
        }
    }

    /**
     * Comprueba los mensajes parametrizados con valores distintos para cada marcador.
     */
    public function testParameterReplacement(): void
    {
        // El recurso incluye el artículo para conservar la concordancia en español.
        $this->assertSame(
            'Se actualizó la cuenta.',
            __('spanish::common.updated', ['resource' => 'la cuenta'], 'es')
        );

        // Verificamos que los nombres, las cantidades y los estados ocupen el lugar correcto.
        $this->assertSame(
            'Se asignó el rol «Editor» a Ana.',
            __('spanish::roles.assigned', ['user' => 'Ana', 'role' => 'Editor'], 'es')
        );
        $this->assertSame(
            'Las existencias de «Papel» pasaron de 12 a 8.',
            __('spanish::inventory.stock_adjusted', ['product' => 'Papel', 'previous' => 12, 'current' => 8], 'es')
        );
        $this->assertSame(
            'El pedido A-42 pasó de «Pendiente» a «Confirmado».',
            __('spanish::orders.status_changed', ['order' => 'A-42', 'previous' => 'Pendiente', 'current' => 'Confirmado'], 'es')
        );
    }

    /**
     * Detecta claves repetidas en los arreglos literales de los catálogos PHP.
     */
    public function testCatalogKeysAreUnique(): void
    {
        foreach (glob(__DIR__.'/../resources/lang/es/*.php') as $file) {
            // Cada entrada declarada con => debe conservarse tras la carga, incluso en grupos anidados.
            $tokens = PhpToken::tokenize(file_get_contents($file));
            $declared = count(array_keys(array_column($tokens, 'id'), T_DOUBLE_ARROW, true));
            $loaded = count(require $file, COUNT_RECURSIVE);

            $this->assertSame($declared, $loaded, 'Posible clave duplicada en '.basename($file));
        }
    }
}
