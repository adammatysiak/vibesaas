<?php

namespace App\Core\Ai;

use Symfony\Component\Finder\Finder;

class ModuleAgentRegistry
{
    public function agents(): array
    {
        return $this->classes('Ai/Agents');
    }

    public function tools(): array
    {
        return $this->classes('Ai/Tools');
    }

    private function classes(string $suffix): array
    {
        $base = app_path('Modules');
        if (! is_dir($base)) {
            return [];
        }
        $files = Finder::create()->files()->path(str_replace('/', DIRECTORY_SEPARATOR, $suffix))->name('*.php')->in($base);

        return collect(iterator_to_array($files))->map(fn ($file) => 'App\\Modules\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname()))->values()->all();
    }
}
