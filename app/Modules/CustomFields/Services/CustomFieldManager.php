<?php

namespace App\Modules\CustomFields\Services;

use App\Modules\CustomFields\Models\CustomFieldDefinition;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Factory as ValidatorFactory;

class CustomFieldManager
{
    /**
     * @param  list<string>  $rules
     */
    public function define(
        string $entity,
        string $key,
        string $type = 'string',
        array $rules = [],
        bool $indexed = false,
        bool $active = true,
    ): CustomFieldDefinition {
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
                    'rules' => $rules,
                    'indexed' => $indexed,
                ],
            ]
        );
    }

    /**
     * @return EloquentCollection<int,CustomFieldDefinition>
     */
    public function definitionsFor(string $entity, bool $onlyActive = true): EloquentCollection
    {
        $query = CustomFieldDefinition::query()
            ->where('name', 'like', $this->normalizeEntity($entity).'.%')
            ->orderBy('name');

        if ($onlyActive) {
            $query->where('status', 'active');
        }

        return $query->get();
    }

    /**
     * @return array<string,array<int,string>>
     */
    public function rulesFor(string $entity): array
    {
        return $this->definitionsFor($entity)
            ->mapWithKeys(function (CustomFieldDefinition $field): array {
                $data = (array) $field->getAttribute('data');
                $rules = data_get($data, 'rules', []);
                $key = data_get($data, 'key');
                if (! is_string($key) || $key === '') {
                    return [];
                }

                return [
                    $key => collect(is_array($rules) ? $rules : [])
                        ->filter(fn (mixed $rule): bool => is_string($rule))
                        ->values()
                        ->all(),
                ];
            })
            ->all();
    }

    /**
     * @param  array<string,mixed>  $customFields
     * @return array<string,mixed>
     */
    public function validate(string|Model $entity, array $customFields): array
    {
        $entityName = $entity instanceof Model ? $entity->getTable() : $entity;
        $rules = $this->rulesFor($entityName);

        return app(ValidatorFactory::class)->make($customFields, $rules)->validate();
    }

    /**
     * @param  array<string,mixed>  $customFields
     * @return array<string,mixed>
     */
    public function indexedPayload(string|Model $entity, array $customFields): array
    {
        $entityName = $entity instanceof Model ? $entity->getTable() : $entity;

        return $this->definitionsFor($entityName)
            ->filter(fn (CustomFieldDefinition $field): bool => (bool) data_get($field->getAttribute('data'), 'indexed', false))
            ->mapWithKeys(function (CustomFieldDefinition $field) use ($customFields): array {
                $keyValue = data_get($field->getAttribute('data'), 'key');
                if (! is_string($keyValue) || $keyValue === '') {
                    return [];
                }

                return [$keyValue => data_get($customFields, $keyValue)];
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
