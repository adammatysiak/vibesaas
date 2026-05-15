<?php

namespace App\Core\Modularity;

class ModuleManifest
{
    /**
     * @param  list<string>  $dependencies
     * @param  array<string,mixed>  $capabilities
     */
    public function __construct(public readonly string $id, public readonly string $name, public readonly string $path, public readonly array $dependencies = [], public readonly array $capabilities = []) {}

    public static function fromFile(string $file): self
    {
        $data = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        if (! is_array($data)) {
            throw new \RuntimeException("Invalid module manifest: {$file}");
        }

        $id = $data['id'] ?? null;
        if (! is_string($id) || $id === '') {
            throw new \RuntimeException("Module manifest missing valid id: {$file}");
        }

        $name = $data['name'] ?? null;
        $dependencies = $data['dependencies'] ?? [];
        $capabilities = $data['capabilities'] ?? [];

        return new self(
            $id,
            is_string($name) && $name !== '' ? $name : str($id)->headline()->toString(),
            dirname($file),
            is_array($dependencies) ? array_values(array_filter($dependencies, is_string(...))) : [],
            is_array($capabilities) ? $capabilities : [],
        );
    }
}
