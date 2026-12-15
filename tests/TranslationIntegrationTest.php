<?php

namespace Ahinest\LaravelSpanish\Tests;

use Ahinest\LaravelSpanish\Catalogs;
use Illuminate\Filesystem\Filesystem;
use Mockery;
use Orchestra\Testbench\Attributes\DefineEnvironment;
use Orchestra\Testbench\TestCase;

/**
 * Prueba la integración con la aplicación y los comandos en un entorno aislado.
 *
 * - defineEnvironment() configura una ruta de idiomas exclusiva de cada prueba.
 * - disableAutoLoad() simula la desactivación desde la configuración local.
 * - warmTranslator() consulta el traductor antes del arranque de los proveedores.
 * - testEarlyResolution() comprueba la convivencia con otros catálogos y la caché inicial.
 * - tearDown() elimina los archivos temporales.
 * - testValidator() comprueba mensajes reales sin publicación.
 * - testOverrides() verifica la prioridad y las personalizaciones parciales.
 * - testLocales() comprueba el idioma seleccionado y el de respaldo.
 * - testDisabled() verifica el funcionamiento sin carga automática.
 * - testPublication() comprueba la publicación repetida, opcional y forzada.
 * - testInterruptedPublication() comprueba que se pueda reintentar una escritura fallida.
 * - testCheck() comprueba el resultado satisfactorio sin escrituras.
 * - testCheckFailures() verifica los diagnósticos de mensajes dañados.
 * - testConfigurationCache() comprueba la configuración compilada.
 */
final class TranslationIntegrationTest extends TestCase
{
    /** Activa el descubrimiento del proveedor en Testbench. */
    protected $enablesPackageDiscoveries = true;

    private string $directory;

    /**
     * Asigna a la aplicación una ruta de idiomas distinta de la predeterminada.
     */
    protected function defineEnvironment($app): void
    {
        // La raíz temporal pertenece exclusivamente a esta ejecución.
        $this->directory = __DIR__.'/../.phpunit.cache/lang-'.bin2hex(random_bytes(8));
        $app->useLangPath($this->directory);
        $app['config']->set(['app.locale' => 'es', 'app.fallback_locale' => 'en']);
    }

    /**
     * Desactiva la carga general antes del arranque del proveedor.
     */
    protected function disableAutoLoad($app): void
    {
        // La opción debe respetarse igual que en un archivo de configuración local.
        $app['config']->set('spanish.auto_load', false);
    }

    /**
     * Simula un proveedor que ya consultó archivos locales y de otro paquete.
     */
    protected function warmTranslator($app): void
    {
        // La aplicación aún no ha ejecutado los métodos boot de los proveedores.
        $app->booting(function () use ($app) {
            $path = $app->langPath();
            $app['files']->ensureDirectoryExists("$path/other/es");
            $app['files']->put("$path/other/es/common.php", "<?php return ['welcome' => 'Otro saludo'];");
            $app['files']->put("$path/other/es.json", '{"External":"Externo"}');
            $app['files']->put("$path/es.json", '{"Hello!":"Saludo local"}');

            $translator = $app['translator'];
            $translator->addNamespace('other', "$path/other");
            $translator->addJsonPath("$path/other");
            $translator->addLines(['auth.password' => 'Mensaje en memoria'], 'es');
            $translator->get('other::common.welcome', [], 'es');
        });
    }

    /**
     * Conserva las líneas locales, los demás namespaces y el JSON ya consultado.
     */
    #[DefineEnvironment('warmTranslator')]
    public function testEarlyResolution(): void
    {
        // La primera consulta anterior al arranque ya llenó la caché JSON del traductor.
        $this->assertSame('Externo', __('External'));
        $this->assertSame('Otro saludo', __('other::common.welcome'));
        $this->assertSame('Bienvenido', __('spanish::common.welcome'));
        $this->assertSame('Saludo local', __('Hello!'));
        $this->assertSame('Ir a la página 2', __('Go to page :page', ['page' => 2]));
        $this->assertSame('Mensaje en memoria', __('auth.password'));
        $this->assertSame('Estas credenciales no coinciden con nuestros registros.', __('auth.failed'));
        $this->assertSame('{"Hello!":"Saludo local"}', file_get_contents(lang_path('es.json')));
    }

    /**
     * Retira la carpeta de prueba sin tocar el directorio de idiomas de Testbench.
     */
    protected function tearDown(): void
    {
        // Las pruebas de solo lectura no necesitan crear la carpeta.
        if (isset($this->directory) && is_dir($this->directory)) {
            (new Filesystem())->deleteDirectory($this->directory);
        }

        parent::tearDown();
    }

    /**
     * Valida datos con las reglas nativas sin crear archivos locales.
     */
    public function testValidator(): void
    {
        // Las dos reglas ejercitan una clave simple y una variante anidada.
        $errors = validator(['clave' => 'abc'], ['nombre' => 'required', 'clave' => 'string|min:5'])->errors();

        $this->assertSame('El campo nombre es obligatorio.', $errors->first('nombre'));
        $this->assertSame('El campo clave debe tener al menos 5 caracteres.', $errors->first('clave'));
        $this->assertDirectoryDoesNotExist($this->directory);
    }

    /**
     * Combina mensajes locales, claves propias y valores del paquete en el mismo grupo.
     */
    public function testOverrides(): void
    {
        // Simulamos archivos parciales de la aplicación, incluido un atributo con puntos.
        $files = $this->app['files'];
        $files->ensureDirectoryExists(lang_path('es'));
        $files->ensureDirectoryExists(lang_path('vendor/spanish/es'));
        $files->put(lang_path('es/validation.php'), "<?php return [
            'min' => ['string' => 'Usa :min caracteres para :attribute.'],
            'custom' => ['items.*.name' => ['required' => 'Falta el nombre.']],
            'local' => 'Mensaje propio.',
        ];");
        $files->put(lang_path('es.json'), '{"Go to page :page":"Página :page","Local":"Propio"}');
        $files->put(lang_path('vendor/spanish/es/common.php'), "<?php return ['welcome' => 'Hola'];");

        $this->assertSame('Usa 5 caracteres para clave.', validator(['clave' => 'abc'], ['clave' => 'min:5'])->errors()->first('clave'));
        $this->assertSame('El valor del campo edad debe ser al menos 18.', __('validation.min.numeric', ['attribute' => 'edad', 'min' => 18]));
        $this->assertSame('Falta el nombre.', __('validation.custom')['items.*.name']['required']);
        $this->assertSame('Mensaje propio.', __('validation.local'));
        $this->assertSame('Página 3', __('Go to page :page', ['page' => 3]));
        $this->assertSame('Propio', __('Local'));
        $this->assertSame('¡Hola!', __('Hello!'));

        // Las personalizaciones empresariales se limitan al namespace.
        $this->assertSame('Hola', __('spanish::common.welcome'));
        $this->assertSame('Se actualizó la cuenta.', __('spanish::common.updated', ['resource' => 'la cuenta']));
        $this->assertSame('common.welcome', __('common.welcome'));
    }

    /**
     * Conserva el inglés y la resolución habitual de claves ausentes.
     */
    public function testLocales(): void
    {
        // La aplicación elige el idioma y Laravel decide cuándo recurrir al respaldo.
        $translator = $this->app['translator'];
        $this->assertSame('es', $translator->getLocale());
        $this->assertSame('en', $translator->getFallback());
        $this->assertSame('Next &raquo;', __('pagination.next', [], 'en'));
        $this->assertSame('Next &raquo;', __('pagination.next', [], 'fr'));
        $this->assertSame('pagination.next', $translator->get('pagination.next', [], 'fr', false));
        $this->assertSame('Hello!', __('Hello!', [], 'en'));
    }

    /**
     * La desactivación afecta únicamente a las líneas globales del paquete.
     */
    #[DefineEnvironment('disableAutoLoad')]
    public function testDisabled(): void
    {
        // Las búsquedas sin respaldo dejan ver si algún grupo se cargó por error.
        $translator = $this->app['translator'];
        $this->assertSame('validation.required', $translator->get('validation.required', [], 'es', false));
        $this->assertSame('Hello!', __('Hello!'));
        $this->assertSame('Bienvenido', __('spanish::common.welcome'));
        $this->assertSame('La contraseña es incorrecta.', __('spanish::auth.password'));

        // La falta de mensajes efectivos no debe quedar oculta por el inglés de respaldo.
        $this->artisan('spanish:check')->expectsOutput('Mensaje ausente o vacío: auth.failed')->assertExitCode(1);
    }

    /**
     * Verifica las rutas de destino y la protección de archivos existentes.
     */
    public function testPublication(): void
    {
        // La primera ejecución solo instala los recursos generales.
        $this->artisan('spanish:install')->expectsOutput('Publicado: es.json')->assertSuccessful();
        foreach (Catalogs::GENERAL as $group) {
            $this->assertFileEquals(Catalogs::PATH."/es/$group.php", lang_path("es/$group.php"));
        }
        $this->assertFileEquals(Catalogs::PATH.'/es.json', lang_path('es.json'));
        $this->assertDirectoryDoesNotExist(lang_path('vendor'));

        // Una segunda ejecución debe respetar tanto el PHP local como el JSON.
        $custom = "<?php return ['required' => 'Personalizado'];";
        file_put_contents(lang_path('es/validation.php'), $custom);
        file_put_contents(lang_path('es.json'), '{}');
        $this->artisan('spanish:install --business')->expectsOutput('Conservado: es/validation.php')->assertSuccessful();
        $this->assertSame($custom, file_get_contents(lang_path('es/validation.php')));
        $this->assertSame('{}', file_get_contents(lang_path('es.json')));
        foreach (Catalogs::BUSINESS as $group) {
            $this->assertFileEquals(Catalogs::PATH."/es/$group.php", lang_path("vendor/spanish/es/$group.php"));
        }

        // La opción de reemplazo se aplica solo a los grupos seleccionados.
        $business = lang_path('vendor/spanish/es/common.php');
        file_put_contents($business, $custom);
        $this->artisan('spanish:install --business')->assertSuccessful();
        $this->assertSame($custom, file_get_contents($business));
        $this->artisan('spanish:install --force')->assertSuccessful();
        $this->assertSame($custom, file_get_contents($business));
        $this->assertFileEquals(Catalogs::PATH.'/es/validation.php', lang_path('es/validation.php'));
        $this->assertFileEquals(Catalogs::PATH.'/es.json', lang_path('es.json'));
        $this->artisan('spanish:install --business --force')->assertSuccessful();
        $this->assertFileEquals(Catalogs::PATH.'/es/common.php', $business);
    }

    /**
     * Comprueba que un fallo posterior a la creación no bloquee futuras publicaciones.
     */
    public function testInterruptedPublication(): void
    {
        $target = lang_path('es.json');
        $this->app['files']->ensureDirectoryExists(lang_path('es'));
        file_put_contents(lang_path('es/auth.php'), '<?php return [];');

        // Interrumpimos una sola publicación tras abrir su destino exclusivo.
        $files = Mockery::mock(Filesystem::class)->makePartial();
        $interrupted = false;
        $files->shouldReceive('get')->with(Catalogs::PATH.'/es.json')->once()
            ->andReturnUsing(function () use ($target, &$interrupted) {
                if (is_file($target)) {
                    $interrupted = file_put_contents($target, 'parcial') === 7;
                }

                throw new \RuntimeException('Lectura interrumpida.');
            });
        $this->app->instance('files', $files);
        $this->artisan('spanish:install')->assertExitCode(1);
        $this->assertTrue($interrupted);
        $this->assertFileDoesNotExist($target);
        $this->assertSame('<?php return [];', file_get_contents(lang_path('es/auth.php')));

        // Reintentamos sin forzar la sustitución de ningún archivo existente.
        $this->app->instance('files', new Filesystem());
        $this->artisan('spanish:install')->assertSuccessful();
        $this->assertFileEquals(Catalogs::PATH.'/es.json', $target);
    }

    /**
     * Comprueba los catálogos efectivos sin instalarlos.
     */
    public function testCheck(): void
    {
        // Una comprobación satisfactoria no debe crear el directorio de idiomas.
        $this->artisan('spanish:check')->assertExitCode(0);
        $this->assertDirectoryDoesNotExist($this->directory);
    }

    /**
     * Detecta mensajes vacíos y parámetros incorrectos sin reparar los archivos.
     */
    public function testCheckFailures(): void
    {
        // El mismo catálogo puede contener errores y extensiones locales válidas.
        $this->app['files']->ensureDirectoryExists(lang_path('es'));
        $custom = "<?php return ['required' => '', 'between' => ['string' => ':attribute :min'], 'local' => 'Local'];";
        file_put_contents(lang_path('es/validation.php'), $custom);
        file_put_contents(lang_path('es.json'), '{"Go to page :page":"Página :number"}');

        $this->artisan('spanish:check')
            ->expectsOutput('Parámetros diferentes: validation.between.string')
            ->expectsOutput('Esperados: :attribute, :max, :min')
            ->expectsOutput('Encontrados: :attribute, :min')
            ->expectsOutput('Mensaje ausente o vacío: validation.required')
            ->expectsOutput('Clave adicional: validation.local')
            ->expectsOutput('Parámetros diferentes: es.json.Go to page :page')
            ->expectsOutput('Esperados: :page')
            ->expectsOutput('Encontrados: :number')
            ->assertExitCode(1);
        $this->assertSame($custom, file_get_contents(lang_path('es/validation.php')));
    }

    /**
     * Ejecuta config:cache con una ruta exclusiva para esta prueba.
     */
    public function testConfigurationCache(): void
    {
        // Aislamos la caché y restauramos el entorno aunque falle una aserción.
        $previous = $_ENV['APP_CONFIG_CACHE'] ?? null;
        $_ENV['APP_CONFIG_CACHE'] = 'bootstrap/cache/spanish-'.bin2hex(random_bytes(8)).'.php';
        $path = $this->app->basePath($_ENV['APP_CONFIG_CACHE']);

        try {
            $this->assertSame($path, $this->app->getCachedConfigPath());
            $this->artisan('config:cache')->assertSuccessful();
            $this->assertTrue((require $path)['spanish']['auto_load']);
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
            unset($_ENV['APP_CONFIG_CACHE']);
            if ($previous !== null) {
                $_ENV['APP_CONFIG_CACHE'] = $previous;
            }
        }
    }
}
