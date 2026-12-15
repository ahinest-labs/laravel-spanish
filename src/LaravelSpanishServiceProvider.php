<?php

namespace Ahinest\LaravelSpanish;

use Ahinest\LaravelSpanish\Console\CheckCommand;
use Ahinest\LaravelSpanish\Console\InstallCommand;
use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\Translator;

/**
 * Integra las traducciones del paquete con Laravel.
 *
 * - register() incorpora la configuración y registra las traducciones al resolver el traductor.
 * - boot() registra los comandos de consola.
 * - loadGeneralTranslations() conserva las personalizaciones de la aplicación.
 */
final class LaravelSpanishServiceProvider extends ServiceProvider
{
    /**
     * Permite configurar la carga automática sin publicar archivos.
     */
    public function register(): void
    {
        // Laravel omite esta combinación cuando ya tiene la configuración en caché.
        $this->mergeConfigFrom(__DIR__.'/../config/spanish.php', 'spanish');

        // Otra extensión puede consultar el JSON antes de boot y llenar la caché del traductor.
        $this->loadTranslationsFrom(Catalogs::PATH, 'spanish');
        $this->callAfterResolving('translator', function (Translator $translator): void {
            if ($this->app['config']->get('spanish.auto_load')) {
                $translator->addJsonPath(Catalogs::PATH);
                $this->loadGeneralTranslations($translator);
            }
        });
    }

    /**
     * Habilita la publicación y la comprobación desde Artisan.
     */
    public function boot(): void
    {
        // La publicación y la verificación requieren una invocación explícita.
        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class, CheckCommand::class]);
        }
    }

    /**
     * Registra únicamente los cuatro grupos generales en el traductor de Laravel.
     */
    private function loadGeneralTranslations(Translator $translator): void
    {
        foreach (Catalogs::GENERAL as $group) {
            // El cargador devuelve las líneas locales sin aplicar el idioma de respaldo.
            $defaults = require Catalogs::PATH."/es/$group.php";
            $local = $translator->getLoader()->load('es', $group, '*');
            $messages = array_replace_recursive($defaults, $local);

            // Mantenemos cada subárbol intacto, incluso las claves con puntos de validation.custom.
            $lines = [];
            foreach ($messages as $key => $message) {
                $lines["$group.$key"] = $message;
            }

            $translator->addLines($lines, 'es');
        }
    }
}
