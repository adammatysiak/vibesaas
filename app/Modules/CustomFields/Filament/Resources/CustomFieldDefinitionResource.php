<?php

namespace App\Modules\CustomFields\Filament\Resources;

use App\Modules\CustomFields\Filament\Resources\CustomFieldDefinitionResource\Pages;
use App\Modules\CustomFields\Models\CustomFieldDefinition;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomFieldDefinitionResource extends Resource
{
    protected static ?string $model = CustomFieldDefinition::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Custom Fields';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->helperText('Use {entity}.{key} format.')->maxLength(255),
            TextInput::make('data.entity')->label('Entity')->required()->maxLength(120),
            TextInput::make('data.key')->label('Field Key')->required()->maxLength(120),
            TextInput::make('data.type')->label('Type')->default('string')->required()->maxLength(40),
            TextInput::make('status')->default('active')->required()->maxLength(40),
            Toggle::make('data.indexed')->label('Indexed for search')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('data.entity')->label('Entity')->searchable(),
            TextColumn::make('data.key')->label('Key')->searchable(),
            TextColumn::make('data.type')->label('Type'),
            TextColumn::make('status')->badge(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCustomFieldDefinition::route('/'),
        ];
    }
}
