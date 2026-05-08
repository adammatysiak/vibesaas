<?php

namespace App\Modules\CustomFields\Services;

use App\Modules\CustomFields\Models\CustomFieldDefinition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Factory as ValidatorFactory;

class CustomFieldManager
{
    public function define(string $entity, string $key, string $type = 'string', array $rules = []): CustomFieldDefinition
    {
        return CustomFieldDefinition::query()->updateOrCreate(
            ['name' => "{$entity}.{$key}"],
            ['status' => $type, 'data' => ['entity' => $entity, 'key' => $key, 'rules' => $rules]]
        );
    }

    public function validate(Model $model, array $customFields): void
    {
        $rules = CustomFieldDefinition::query()
            ->where('name', 'like', $model->getTable().'.%')
            ->get()
            ->mapWithKeys(fn ($field) => [data_get($field->getAttribute('data'), 'key') => data_get($field->getAttribute('data'), 'rules', [])])
            ->all();

        app(ValidatorFactory::class)->make($customFields, $rules)->validate();
    }
}
