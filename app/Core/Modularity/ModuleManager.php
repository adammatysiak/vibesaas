<?php

namespace App\Core\Modularity;

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;

class ModuleManager
{
    public function all(): Collection
    {
        $path = config('vibesaas.modules_path', app_path('Modules'));
        if (! is_dir($path)) {
            return collect();
        }
        $finder = Finder::create()->files()->depth('== 1')->name('module.json')->in($path);

        return collect(iterator_to_array($finder))->map(fn ($file) => ModuleManifest::fromFile($file->getRealPath()))->keyBy('id');
    }
}
