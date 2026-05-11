<?php

namespace App\Modules\Notifications\Filament\Resources;

use App\Modules\Notifications\Filament\Resources\NotificationRouteResource\Pages;
use App\Modules\Notifications\Models\NotificationRoute;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NotificationRouteResource extends Resource
{
    protected static ?string $model = NotificationRoute::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'Notification Routes';

    protected static string|\UnitEnum|null $navigationGroup = 'Notifications';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageNotificationRoute::route('/'),
        ];
    }
}
