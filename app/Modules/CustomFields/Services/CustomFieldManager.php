<?php

namespace App\Modules\CustomFields\Services;

use App\Modules\CustomFields\Models\CustomFieldDefinition;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Factory as ValidatorFactory;

class CustomFieldManager
{
    public function define(
        string $entity,
        string $key,
        string $type = 'string',
        array $rules = [],
        bool $indexed = false,
        bool $active = true,
    ): CustomFieldDefinition
    {
        $entity = $this->normalizeEntity($entity);
        $key = $this->normalizeKey($key);

        return CustomFieldDefinition::query()->updateOrCreate(
            ['name' => $this->fieldName($entity, $key)],
            [
                'status' => $active ? 'active' : 'inactive',
                'data' => [
                    'entity' => $entity,
                    'key' => $key,
                    'type' => $type,
                    'rules' => array_values($rules),
                    'indexed' => $indexed,
                ],
            ]
        );
    }

    public function definitionsFor(string $entity, bool $onlyActive = true): Collection
    {
        $query = CustomFieldDefinition::query()
            ->where('name', 'like', $this->normalizeEntity($entity).'.%')
            ->orderBy('name');

        if ($onlyActive) {
            $query->where('status', 'active');
        }

        return $query->get();
    }

    public function rulesFor(string $entity): array
    {
        return $this->definitionsFor($entity)
            ->mapWithKeys(function (CustomFieldDefinition $field): array {
                $data = (array) $field->getAttribute('data');

                return [
                    (string) data_get($data, 'key') => (array) data_get($data, 'rules', []),
                ];
            })
            ->filter(fn (array $rules, string $key) => $key !== '')
            ->all();
    }

    public function validate(string|Model $entity, array $customFields): array
    {
        $entityName = $entity instanceof Model ? $entity->getTable() : $entity;
        $rules = $this->rulesFor($entityName);

        return app(ValidatorFactory::class)->make($customFields, $rules)->validate();
    }

    public function indexedPayload(string|Model $entity, array $customFields): array
    {
        $entityName = $entity instanceof Model ? $entity->getTable() : $entity;

        return $this->definitionsFor($entityName)
            ->filter(fn (CustomFieldDefinition $field): bool => (bool) data_get($field->getAttribute('data'), 'indexed', false))
            ->mapWithKeys(function (CustomFieldDefinition $field) use ($customFields): array {
                $key = (string) data_get($field->getAttribute('data'), 'key');

                return [$key => data_get($customFields, $key)];
            })
            ->filter(fn (mixed $value): bool => $value !== null && $value !== '')
            ->all();
    }

    private function fieldName(string $entity, string $key): string
    {
        return "{$entity}.{$key}";
    }

    private function normalizeEntity(string $entity): string
    {
        return trim(strtolower($entity));
    }

    private function normalizeKey(string $key): string
    {
        return trim(strtolower($key));
    }
}
