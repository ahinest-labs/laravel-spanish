<?php

namespace Ahinest\LaravelSpanish\Console;

use Ahinest\LaravelSpanish\Catalogs;
use Composer\InstalledVersions;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Throwable;

/**
 * Comprueba los mensajes en español sin modificar los catálogos.
 *
 * - handle() compara las traducciones disponibles con sus referencias.
 * - compare() informa de claves adicionales, ausencias y parámetros incompatibles.
 * - parameters() ordena los marcadores sin perder las repeticiones.
 */
final class CheckCommand extends Command
{
    protected $signature = 'spanish:check';

    protected $description = 'Comprueba las traducciones generales y sus parámetros en español';

    /**
     * Comprueba las líneas efectivas en español sin recurrir al idioma de respaldo.
     */
    public function handle(): int
    {
        try {
            // La referencia proviene del framework instalado, no del inglés de la aplicación.
            $root = InstalledVersions::getInstallPath('laravel/framework');
            $translator = $this->laravel->make('translator');
            $errors = 0;

            foreach (Catalogs::GENERAL as $group) {
                $original = require "$root/src/Illuminate/Translation/lang/en/$group.php";
                $messages = $translator->get($group, [], 'es', false);
                $errors += $this->compare($group, Arr::dot($original), is_array($messages) ? Arr::dot($messages) : []);
            }

            // Laravel usa literales como claves JSON y no distribuye un catálogo en.json.
            $catalog = json_decode(file_get_contents(Catalogs::PATH.'/es.json'), true, 512, JSON_THROW_ON_ERROR);
            $keys = array_keys($catalog);
            $json = $translator->getLoader()->load('es', '*', '*');
            $errors += $this->compare('es.json', array_combine($keys, $keys), $json);
        } catch (Throwable $error) {
            $this->error('No se pudo leer el catálogo. '.$error->getMessage());

            return self::FAILURE;
        }

        if ($errors > 0) {
            $this->error("Errores de traducción: $errors");

            return self::FAILURE;
        }

        $this->info('Las traducciones generales y sus parámetros están completos.');

        return self::SUCCESS;
    }

    /**
     * Devuelve el número de errores y admite claves propias o de versiones posteriores.
     */
    private function compare(string $group, array $reference, array $messages): int
    {
        $errors = 0;
        foreach ($reference as $key => $source) {
            // Los mapas reservados para personalizaciones, como attributes, no son mensajes.
            if (! is_string($source)) {
                continue;
            }

            $value = $messages[$key] ?? null;
            if (! is_string($value) || trim($value) === '') {
                $this->error("Mensaje ausente o vacío: $group.$key");
                $errors++;
                continue;
            }

            // Mostramos los marcadores concretos para poder corregir el archivo sin adivinar la diferencia.
            $expected = $this->parameters($source);
            $actual = $this->parameters($value);
            if ($expected !== $actual) {
                $this->error("Parámetros diferentes: $group.$key");
                $this->line('Esperados: '.(implode(', ', $expected) ?: 'ninguno'));
                $this->line('Encontrados: '.(implode(', ', $actual) ?: 'ninguno'));
                $errors++;
            }
        }

        // Los mensajes adicionales de la aplicación no invalidan la comprobación.
        foreach (array_diff_key($messages, $reference) as $key => $message) {
            $this->line("Clave adicional: $group.$key");
        }

        return $errors;
    }

    /**
     * Extrae cada marcador para admitir cambios de orden en la traducción.
     */
    private function parameters(string $message): array
    {
        preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', $message, $matches);

        // El orden no afecta la sustitución, pero sí el número de apariciones.
        sort($matches[0]);

        return $matches[0];
    }
}
