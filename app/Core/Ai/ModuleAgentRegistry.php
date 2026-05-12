<?php

namespace App\Core\Ai;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Tool;
use Symfony\Component\Finder\Finder;

class ModuleAgentRegistry
{
    public function agents(): array
    {
        return $this->classes('Ai/Agents', Agent::class);
    }

    public function tools(): array
    {
        return $this->classes('Ai/Tools', Tool::class);
    }

    private function classes(string $suffix, string $contract): array
    {
        $base = app_path('Modules');
        if (! is_dir($base)) {
            return [];
        }
        $files = Finder::create()->files()->path(str_replace('/', DIRECTORY_SEPARATOR, $suffix))->name('*.php')->in($base);

        return collect(iterator_to_array($files))
            ->map(fn ($file) => 'App\\Modules\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname()))
            ->filter(fn (string $class) => class_exists($class) && is_subclass_of($class, $contract))
            ->values()
            ->all();
    }
}
