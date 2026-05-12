<?php

namespace App\Modules\Webhooks\Filament\Resources;

use App\Modules\Webhooks\Filament\Resources\WebhookInboundEventResource\Pages;
use App\Modules\Webhooks\Models\WebhookInboundEvent;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WebhookInboundEventResource extends Resource
{
    protected static ?string $model = WebhookInboundEvent::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static ?string $navigationLabel = 'Inbound Events';

    protected static string|\UnitEnum|null $navigationGroup = 'Webhooks';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('status')->badge(),
            TextColumn::make('received_at')->dateTime()->sortable(),
            TextColumn::make('processed_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWebhookInboundEvent::route('/'),
        ];
    }
}
