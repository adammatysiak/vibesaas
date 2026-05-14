<?php

namespace App\Core\Modularity;

class ModuleManifest
{
    /**
     * @param list<string> $dependencies
     * @param array<string,mixed> $capabilities
     */
    public function __construct(public readonly string $id, public readonly string $name, public readonly string $path, public readonly array $dependencies = [], public readonly array $capabilities = []) {}

    public static function fromFile(string $file): self
    {
        $data = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);

        return new self($data['id'], $data['name'] ?? str($data['id'])->headline()->toString(), dirname($file), $data['dependencies'] ?? [], $data['capabilities'] ?? []);
    }
}
