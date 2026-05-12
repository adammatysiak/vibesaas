<?php

namespace App\Modules\AiHub\Filament\Resources;

use App\Modules\AiHub\Filament\Resources\MutationApprovalResource\Pages;
use App\Modules\AiHub\Models\MutationApproval;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MutationApprovalResource extends Resource
{
    protected static ?string $model = MutationApproval::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Approvals';

    protected static string|\UnitEnum|null $navigationGroup = 'AI';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('tool')->required()->maxLength(255),
            TextInput::make('status')->required()->maxLength(40),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('tool')->searchable()->limit(70),
            TextColumn::make('status')->badge(),
            TextColumn::make('user_id')->label('User'),
            TextColumn::make('approved_at')->dateTime(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMutationApproval::route('/'),
        ];
    }
}
