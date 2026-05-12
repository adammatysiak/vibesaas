<?php

namespace App\Modules\Search\Filament\Resources;

use App\Modules\Search\Filament\Resources\EmbeddedDocumentResource\Pages;
use App\Modules\Search\Models\EmbeddedDocument;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmbeddedDocumentResource extends Resource
{
    protected static ?string $model = EmbeddedDocument::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $navigationLabel = 'Embedded Documents';

    protected static string|\UnitEnum|null $navigationGroup = 'Search';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('source_type')->required()->maxLength(255),
            TextInput::make('source_id')->maxLength(255),
            Textarea::make('content')->required()->rows(8),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('source_type')->searchable()->limit(50),
            TextColumn::make('source_id')->searchable(),
            TextColumn::make('content')->searchable()->limit(80),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageEmbeddedDocument::route('/'),
        ];
    }
}
