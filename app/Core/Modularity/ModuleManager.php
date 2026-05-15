<?php

namespace App\Core\Modularity;

use Illuminate\Support\Collection;
use RuntimeException;
use Symfony\Component\Finder\Finder;

class ModuleManager
{
    /**
     * @var Collection<string, ModuleManifest>|null
     */
    private ?Collection $cached = null;

    /**
     * @return Collection<string, ModuleManifest>
     */
    public function all(): Collection
    {
        if ($this->cached !== null) {
            return $this->cached;
        }

        $cacheFile = $this->cacheFile();
        if (is_file($cacheFile)) {
            return $this->cached = $this->hydrate(require $cacheFile);
        }

        return $this->cached = $this->sort($this->discover());
    }

    public function find(string $id): ?ModuleManifest
    {
        return $this->all()->get($id);
    }

    public function clearCache(): void
    {
        $this->cached = null;
        if (is_file($this->cacheFile())) {
            @unlink($this->cacheFile());
        }
    }

    public function cache(): string
    {
        $modules = $this->sort($this->discover());
        $payload = $modules->map(fn (ModuleManifest $m) => [
            'id' => $m->id,
            'name' => $m->name,
            'path' => $m->path,
            'dependencies' => $m->dependencies,
            'capabilities' => $m->capabilities,
        ])->all();

        $file = $this->cacheFile();
        @mkdir(dirname($file), 0o755, true);
        file_put_contents($file, '<?php return '.var_export($payload, true).';'.PHP_EOL);

        return $file;
    }

    /**
     * @return Collection<string, ModuleManifest>
     */
    private function discover(): Collection
    {
        $configuredPath = config('vibesaas.modules_path', app_path('Modules'));
        $path = is_string($configuredPath) && $configuredPath !== '' ? $configuredPath : app_path('Modules');
        if (! is_dir($path)) {
            return collect();
        }

        $finder = Finder::create()->files()->depth('== 1')->name('module.json')->in($path);

        return collect(iterator_to_array($finder))
            ->map(fn ($file) => ModuleManifest::fromFile($file->getRealPath()))
            ->keyBy('id');
    }

    /**
     * @param  Collection<string, ModuleManifest>  $modules
     * @return Collection<string, ModuleManifest>
     */
    private function sort(Collection $modules): Collection
    {
        $sorted = [];
        $visiting = [];
        $visit = function (string $id) use (&$visit, &$sorted, &$visiting, $modules): void {
            if (isset($sorted[$id])) {
                return;
            }
            if (isset($visiting[$id])) {
                throw new RuntimeException("Module dependency cycle detected at '{$id}'.");
            }

            $module = $modules->get($id);
            if ($module === null) {
                throw new RuntimeException("Unknown module dependency: '{$id}'.");
            }

            $visiting[$id] = true;
            foreach ($module->dependencies as $dep) {
                $visit($dep);
            }
            unset($visiting[$id]);
            $sorted[$id] = $module;
        };

        foreach ($modules->keys() as $id) {
            $visit($id);
        }

        return collect($sorted);
    }

    /**
     * @param list<array{
     *   id:string,
     *   name:string,
     *   path:string,
     *   dependencies?:list<string>,
     *   capabilities?:array<string,mixed>
     * }> $cached
     * @return Collection<string, ModuleManifest>
     */
    private function hydrate(array $cached): Collection
    {
        return collect($cached)->map(fn (array $row) => new ModuleManifest(
            $row['id'],
            $row['name'],
            $row['path'],
            $row['dependencies'] ?? [],
            $row['capabilities'] ?? [],
        ))->keyBy('id');
    }

    private function cacheFile(): string
    {
        return base_path('bootstrap/cache/modules.php');
    }
}
