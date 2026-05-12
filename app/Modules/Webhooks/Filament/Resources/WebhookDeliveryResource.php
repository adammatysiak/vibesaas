<?php

namespace App\Modules\Webhooks\Filament\Resources;

use App\Modules\Webhooks\Filament\Resources\WebhookDeliveryResource\Pages;
use App\Modules\Webhooks\Models\WebhookDelivery;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WebhookDeliveryResource extends Resource
{
    protected static ?string $model = WebhookDelivery::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationLabel = 'Webhook Deliveries';

    protected static string|\UnitEnum|null $navigationGroup = 'Webhooks';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('event')->searchable(),
            TextColumn::make('status')->badge(),
            TextColumn::make('attempts')->sortable(),
            TextColumn::make('available_at')->dateTime()->sortable(),
            TextColumn::make('delivered_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWebhookDelivery::route('/'),
        ];
    }
}
