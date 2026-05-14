<?php

namespace App\Core\Encryption;

class EncryptionMap
{
    /** @param array<string, list<string>> $fields */
    public function __construct(private array $fields = []) {}

    public function protect(string $model, string $field): void
    {
        $this->fields[$model] ??= [];

        if (! in_array($field, $this->fields[$model], true)) {
            $this->fields[$model][] = $field;
        }
    }

    /**
     * @return list<string>
     */
    public function encrypted(string $model): array
    {
        return $this->fields[$model] ?? [];
    }

    public function shouldEncrypt(string $model, string $field): bool
    {
        return in_array($field, $this->encrypted($model), true);
    }
}
