<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeActionCommand extends Command
{
    protected $signature = 'make:action {name : The name of the action}
                            {--force : Overwrite existing file}';

    protected $description = 'Create a new action class';

    public function handle(): int
    {
        $name = $this->argument('name');
        $force = $this->option('force');

        // Определяем путь и namespace
        if (Str::contains($name, '/')) {
            $pathParts = explode('/', $name);
            $className = array_pop($pathParts);
            $namespace = 'App\\Actions\\' . implode('\\', $pathParts);
            $directory = app_path('Actions/' . implode('/', $pathParts));
        } else {
            $className = $name;
            $namespace = 'App\\Actions';
            $directory = app_path('Actions');
        }

        // Полный путь к файлу
        $filePath = $directory . '/' . $className . '.php';

        // Проверяем существование файла
        if (File::exists($filePath) && !$force) {
            $this->error("Action {$className} already exists!");
            return self::FAILURE;
        }

        // Создаем директорию если не существует
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Генерируем содержимое файла
        $stub = $this->generateStub($namespace, $className);

        // Создаем файл
        File::put($filePath, $stub);

        $this->info("Action [{$filePath}] created successfully!");

        return self::SUCCESS;
    }

    protected function generateStub(string $namespace, string $className): string
    {
        return <<<PHP
<?php

namespace {$namespace};

use App\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class {$className} extends Action
{
    /**
     * Execute the action.
     *
     * @param array \$data
     * @return Model|array|bool
     */
    public function execute(array \$data): Model|array|bool
    {
        try {
            return \$this->transaction(function () use (\$data) {
                // Business logic here

                Log::info('{$className} executed successfully');

                return true;
            });
        } catch (\Exception \$e) {
            Log::error('{$className} failed', [
                'error' => \$e->getMessage(),
                'data' => \$data
            ]);

            \$this->handleException(\$e);
        }
    }
}
PHP;
    }
}
