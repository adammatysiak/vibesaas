<?php

namespace App\Modules\Automations\Filament\Resources;

use App\Modules\Automations\Filament\Resources\AutomationWorkflowResource\Pages;
use App\Modules\Automations\Models\AutomationWorkflow;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AutomationWorkflowResource extends Resource
{
    protected static ?string $model = AutomationWorkflow::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Workflows';

    protected static string|\UnitEnum|null $navigationGroup = 'Automation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('trigger')
                ->required()
                ->maxLength(120)
                ->helperText('Domain event trigger (for example: ticket.created) or schedule keyword (daily/weekly/hourly).'),
            Toggle::make('enabled')->default(true),
            TextInput::make('definition.agent')
                ->label('Agent class')
                ->required()
                ->maxLength(255),
            Textarea::make('definition.prompt')
                ->label('Prompt template')
                ->rows(4)
                ->helperText('Use placeholders like {{ payload_json }}, {{ payload.subject }}, or {{ context_json }}.'),
            Toggle::make('definition.queued')->default(true),
            Select::make('definition.schedule.frequency')
                ->label('Schedule frequency')
                ->options([
                    'hourly' => 'Hourly',
                    'daily' => 'Daily',
                    'weekly' => 'Weekly',
                ])
                ->placeholder('Event-driven workflow')
                ->native(false),
            TextInput::make('definition.schedule.at')
                ->label('Schedule at (HH:MM)')
                ->placeholder('08:00')
                ->maxLength(5),
            TextInput::make('definition.schedule.weekday')
                ->label('Schedule weekday (1-7)')
                ->numeric()
                ->minValue(1)
                ->maxValue(7),
            Repeater::make('definition.conditions')
                ->defaultItems(0)
                ->schema([
                    TextInput::make('path')->required()->maxLength(255),
                    Select::make('operator')
                        ->required()
                        ->options([
                            '=' => '=',
                            '!=' => '!=',
                            '>' => '>',
                            '>=' => '>=',
                            '<' => '<',
                            '<=' => '<=',
                            'in' => 'in',
                            'not_in' => 'not_in',
                            'contains' => 'contains',
                            'exists' => 'exists',
                        ]),
                    TextInput::make('value')->maxLength(255),
                ])
                ->dehydrateStateUsing(function ($state): array {
                    return collect((array) $state)
                        ->map(function ($condition): ?array {
                            if (! is_array($condition)) {
                                return null;
                            }

                            $path = $condition['path'] ?? null;
                            $operator = $condition['operator'] ?? null;

                            if (! is_string($path) || $path === '' || ! is_string($operator) || $operator === '') {
                                return null;
                            }

                            return [$path, $operator, $condition['value'] ?? null];
                        })
                        ->filter()
                        ->values()
                        ->all();
                })
                ->afterStateHydrated(function ($component, $state): void {
                    $component->state(
                        collect((array) $state)
                            ->map(function ($condition): array {
                                if (! is_array($condition)) {
                                    return ['path' => '', 'operator' => '=', 'value' => null];
                                }

                                $path = $condition[0] ?? '';
                                $operator = $condition[1] ?? '=';

                                return [
                                    'path' => is_string($path) ? $path : '',
                                    'operator' => is_string($operator) && $operator !== '' ? $operator : '=',
                                    'value' => $condition[2] ?? null,
                                ];
                            })
                            ->all()
                    );
                })
                ->helperText('Optional AND conditions. Path uses dot-notation over event payload context.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('trigger')->searchable(),
            TextColumn::make('enabled')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'enabled' : 'disabled'),
            TextColumn::make('last_ran_at')->dateTime(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAutomationWorkflow::route('/'),
        ];
    }
}
