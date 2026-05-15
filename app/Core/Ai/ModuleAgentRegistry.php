<?php

namespace App\Core\Ai;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Tool;
use Symfony\Component\Finder\Finder;

class ModuleAgentRegistry
{
    /**
     * @return list<class-string<Agent>>
     */
    public function agents(): array
    {
        return $this->classes('Ai/Agents', Agent::class);
    }

    /**
     * @return list<class-string<Tool>>
     */
    public function tools(): array
    {
        return $this->classes('Ai/Tools', Tool::class);
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $contract
     * @return list<class-string<T>>
     */
    private function classes(string $suffix, string $contract): array
    {
        $base = app_path('Modules');
        if (! is_dir($base)) {
            return [];
        }
        $suffixPath = DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $suffix).DIRECTORY_SEPARATOR;
        $files = Finder::create()
            ->files()
            ->name('*.php')
            ->in($base)
            ->filter(fn (\SplFileInfo $file): bool => str_contains($file->getPathname(), $suffixPath));

        return array_values(collect(iterator_to_array($files))
            ->map(function (\SplFileInfo $file) use ($base): string {
                $relative = str_replace([$base.DIRECTORY_SEPARATOR, '.php'], '', $file->getRealPath() ?: '');

                return 'App\\Modules\\'.ltrim(str_replace(['/', '\\'], '\\', $relative), '\\');
            })
            ->filter(fn (string $class) => class_exists($class) && is_subclass_of($class, $contract))
            ->values()
            ->all());
    }
}
