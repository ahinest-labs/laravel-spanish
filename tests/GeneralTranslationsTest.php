<?php

namespace Ahinest\LaravelSpanish\Tests;

use Composer\InstalledVersions;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;
use Orchestra\Testbench\TestCase;

/**
 * Verifica los mensajes generales y su correspondencia con Laravel.
 *
 * - testAuthentication() comprueba el tiempo de espera al iniciar sesión.
 * - testPagination() verifica los enlaces de navegación.
 * - testPasswordReset() comprueba los mensajes de recuperación.
 * - testValidation() verifica las condiciones y los límites anidados.
 * - testArrayKeysAndBase64() comprueba las reglas array_keys y base64.
 * - testFrameworkCoverage() compara los catálogos con el framework instalado.
 * - assertCatalog() verifica la estructura de cada grupo y sus mensajes.
 * - testJsonMessages() valida los textos literales y sus formas de plural.
 * - testNativeTranslations() comprueba los mensajes generales sin namespace.
 * - assertMessage() verifica el contenido y los parámetros de cada mensaje.
 */
final class GeneralTranslationsTest extends TestCase
{
    /** Activa el descubrimiento del proveedor en la aplicación de prueba. */
    protected $enablesPackageDiscoveries = true;

    /**
     * Verifica la sustitución del tiempo de espera en segundos.
     */
    public function testAuthentication(): void
    {
        // Solicitamos el idioma explícitamente y sin recurrir al idioma de respaldo.
        $message = $this->app['translator']->get('spanish::auth.throttle', ['seconds' => 30], 'es', false);

        $this->assertSame('Demasiados intentos de inicio de sesión. Vuelve a intentarlo en 30 segundos.', $message);
    }

    /**
     * Comprueba el texto y las entidades HTML de ambos enlaces.
     */
    public function testPagination(): void
    {
        // Conservamos las entidades que utilizan las vistas de paginación.
        $this->assertSame('&laquo; Anterior', __('spanish::pagination.previous', [], 'es'));
        $this->assertSame('Siguiente &raquo;', __('spanish::pagination.next', [], 'es'));
    }

    /**
     * Verifica los resultados de restablecer la contraseña.
     */
    public function testPasswordReset(): void
    {
        // Cubrimos tanto la confirmación como el rechazo de un código inválido.
        $this->assertSame('Se ha restablecido tu contraseña.', __('spanish::passwords.reset', [], 'es'));
        $this->assertSame('El código para restablecer la contraseña no es válido.', __('spanish::passwords.token', [], 'es'));
    }

    /**
     * Comprueba una condición y la variante de longitud para cadenas de texto.
     */
    public function testValidation(): void
    {
        // Usamos valores diferentes para detectar sustituciones en posiciones incorrectas.
        $this->assertSame(
            'El campo correo es obligatorio cuando canal tiene el valor email.',
            __('spanish::validation.required_if', ['attribute' => 'correo', 'other' => 'canal', 'value' => 'email'], 'es')
        );
        $this->assertSame(
            'El campo nombre debe tener entre 2 y 50 caracteres.',
            __('spanish::validation.between.string', ['attribute' => 'nombre', 'min' => 2, 'max' => 50], 'es')
        );
    }

    /**
     * Verifica las claves incorporadas en Laravel 13 incluso con un framework anterior.
     */
    public function testArrayKeysAndBase64(): void
    {
        // Estas comprobaciones dependen del catálogo, no de la ejecución del validador.
        $this->assertSame(
            'El campo datos solo puede contener las claves nombre, correo.',
            __('spanish::validation.array_keys', ['attribute' => 'datos', 'values' => 'nombre, correo'], 'es')
        );
        $this->assertSame(
            'El campo imagen debe contener una cadena válida en Base64.',
            __('spanish::validation.base64', ['attribute' => 'imagen'], 'es')
        );
    }

    /**
     * Compara las rutas anidadas y los textos con los originales de la versión instalada.
     */
    public function testFrameworkCoverage(): void
    {
        // Leemos los originales directamente para evitar posibles cambios de la aplicación.
        $path = InstalledVersions::getInstallPath('laravel/framework').'/src/Illuminate/Translation/lang/en';
        $files = glob($path.'/*.php');
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $group = basename($file, '.php');
            $messages = $this->app['translator']->get("spanish::$group", [], 'es', false);
            $this->assertCatalog(require $file, $messages, $group);
        }
    }

    /**
     * Recorre cada nivel sin confundir una clave con puntos con un grupo anidado.
     */
    private function assertCatalog(array $original, mixed $messages, string $group): void
    {
        $this->assertIsArray($messages, $group);

        // Laravel reserva un arreglo vacío para los nombres personalizados de atributos.
        if ($original === []) {
            $this->assertSame([], $messages, $group);
        }

        // Las versiones anteriores pueden tener menos claves que el catálogo del paquete.
        foreach ($original as $key => $source) {
            $path = "$group.$key";
            $this->assertArrayHasKey($key, $messages, $path);

            if (is_array($source)) {
                $this->assertCatalog($source, $messages[$key], $path);
            } else {
                $this->assertMessage($source, $messages[$key], $path);
            }
        }
    }

    /**
     * Comprueba las cadenas literales con un traductor independiente de la aplicación.
     */
    public function testJsonMessages(): void
    {
        // El cargador aislado permite probar el archivo sin registrar una ruta JSON global.
        $loader = new FileLoader(new Filesystem(), __DIR__.'/../resources/lang');
        $translator = new Translator($loader, 'es');
        $messages = $loader->load('es', '*', '*');

        foreach ($messages as $key => $translation) {
            $this->assertMessage($key, $translation, $key);
        }

        // Laravel usa claves distintas para uno y varios errores adicionales.
        $this->assertSame('(y 1 error más)', $translator->choice('(and :count more error)', 1));
        $this->assertSame('(y 3 errores más)', $translator->choice('(and :count more errors)', 3));
        $this->assertSame('Ir a la página 4', $translator->get('Go to page :page', ['page' => 4]));

        // El salto de línea y las comillas forman parte de la clave que usa la vista de correo.
        $key = "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\n"
            .'into your web browser:';
        $this->assertStringContainsString('«Verificar»', $translator->get($key, ['actionText' => 'Verificar']));
    }

    /**
     * Confirma la integración de las traducciones generales con Laravel.
     */
    public function testNativeTranslations(): void
    {
        // Excluimos el idioma de respaldo para exigir traducciones españolas en cada grupo.
        $translator = $this->app['translator'];
        $this->assertSame('El campo :attribute es obligatorio.', $translator->get('validation.required', [], 'es', false));
        $this->assertSame('Ir a la página 3', $translator->get('Go to page :page', ['page' => 3], 'es', false));
        $this->assertSame('La contraseña es incorrecta.', $translator->get('auth.password', [], 'es', false));
        $this->assertSame('Siguiente &raquo;', $translator->get('pagination.next', [], 'es', false));
        $this->assertSame('Se ha restablecido tu contraseña.', $translator->get('passwords.reset', [], 'es', false));
    }

    /**
     * Comprueba que el mensaje tenga texto y conserve cada aparición de sus parámetros.
     */
    private function assertMessage(string $source, mixed $translation, string $key): void
    {
        $this->assertIsString($translation, $key);
        $this->assertNotSame('', trim($translation), $key);

        // El español puede cambiar el orden de los parámetros, pero no su cantidad.
        preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', $source, $expected);
        preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', $translation, $actual);
        $this->assertEqualsCanonicalizing($expected[0], $actual[0], $key);
    }
}
