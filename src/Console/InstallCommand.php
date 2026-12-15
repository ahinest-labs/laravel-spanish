<?php

namespace Ahinest\LaravelSpanish\Console;

use Ahinest\LaravelSpanish\Catalogs;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Throwable;

/**
 * Publica los archivos en la ruta de idiomas de la aplicación.
 *
 * - handle() selecciona los grupos y resume el resultado de la publicación.
 * - publishFile() protege los archivos existentes salvo petición expresa.
 */
final class InstallCommand extends Command
{
    protected $signature = 'spanish:install
        {--business : Publica también los catálogos empresariales}
        {--force : Reemplaza los archivos existentes}';

    protected $description = 'Publica las traducciones en español en la aplicación';

    /**
     * Publica los recursos generales y, opcionalmente, los del namespace spanish.
     */
    public function handle(Filesystem $files): int
    {
        $targets = ['es.json' => 'es.json'];
        foreach (Catalogs::GENERAL as $group) {
            $targets["es/$group.php"] = "es/$group.php";
        }

        // Laravel busca las personalizaciones de un namespace bajo vendor, dentro de lang.
        if ($this->option('business')) {
            foreach (Catalogs::BUSINESS as $group) {
                $targets["es/$group.php"] = "vendor/spanish/es/$group.php";
            }
        } else {
            $this->line('Omitidos sin --business: '.implode(', ', Catalogs::BUSINESS).'.');
        }

        // Un fallo de escritura no impide informar del resultado de los demás archivos.
        $status = self::SUCCESS;
        foreach ($targets as $source => $target) {
            try {
                $this->publishFile($files, $source, $target);
            } catch (Throwable $error) {
                $this->error("No se pudo publicar $target. ".$error->getMessage());
                $status = self::FAILURE;
            }
        }

        return $status;
    }

    /**
     * Escribe una copia completa sin combinar contenidos ni seguir enlaces de destino.
     */
    private function publishFile(Filesystem $files, string $source, string $target): void
    {
        $path = $this->laravel->langPath($target);
        $sourcePath = Catalogs::PATH.'/'.$source;
        $files->ensureDirectoryExists(dirname($path));

        // La creación exclusiva evita sobrescrituras incluso si dos procesos publican a la vez.
        if ($this->option('force')) {
            if (is_link($path)) {
                throw new \RuntimeException('El destino es un enlace simbólico.');
            }

            $files->replace($path, $files->get($sourcePath));
        } else {
            $stream = @fopen($path, 'xb');
            if ($stream === false) {
                if (is_file($path) || is_link($path)) {
                    $this->line("Conservado: $target");

                    return;
                }

                throw new \RuntimeException('No se pudo crear el archivo de destino.');
            }

            try {
                $contents = $files->get($sourcePath);
                if (fwrite($stream, $contents) !== strlen($contents) || ! fflush($stream) || ! fclose($stream)) {
                    throw new \RuntimeException('La escritura quedó incompleta.');
                }
            } catch (Throwable $error) {
                // Solo llegamos aquí si la apertura exclusiva creó este archivo en esta ejecución.
                if (is_resource($stream)) {
                    fclose($stream);
                }
                if (! $files->delete($path)) {
                    throw new \RuntimeException('No se pudo retirar el archivo incompleto.', 0, $error);
                }

                throw $error;
            }
        }

        $this->info("Publicado: $target");
    }
}
