<?php

$rows = [
    ['AiHub', 'MutationApproval', 'App\\Modules\\AiHub\\Models\\MutationApproval', 'heroicon-o-shield-check', 'Approvals', 'AI'],
    ['Automations', 'AutomationWorkflow', 'App\\Modules\\Automations\\Models\\AutomationWorkflow', 'heroicon-o-bolt', 'Workflows', 'Automation'],
    ['Billing', 'BillingPlan', 'App\\Modules\\Billing\\Models\\BillingPlan', 'heroicon-o-credit-card', 'Plans', 'Billing'],
    ['Catalog', 'Product', 'App\\Modules\\Catalog\\Models\\Product', 'heroicon-o-shopping-bag', 'Products', 'Catalog'],
    ['Compliance', 'ActivityLog', 'App\\Modules\\Compliance\\Models\\ActivityLog', 'heroicon-o-document-text', 'Activity Logs', 'Compliance'],
    ['Crm', 'Contact', 'App\\Modules\\Crm\\Models\\Contact', 'heroicon-o-user-group', 'Contacts', 'CRM'],
    ['CustomFields', 'CustomFieldDefinition', 'App\\Modules\\CustomFields\\Models\\CustomFieldDefinition', 'heroicon-o-adjustments-horizontal', 'Custom Fields', 'Settings'],
    ['Directory', 'Tenant', 'App\\Modules\\Directory\\Models\\Tenant', 'heroicon-o-building-office', 'Tenants', 'Directory'],
    ['Helpdesk', 'Ticket', 'App\\Modules\\Helpdesk\\Models\\Ticket', 'heroicon-o-lifebuoy', 'Tickets', 'Helpdesk'],
    ['Inventory', 'Warehouse', 'App\\Modules\\Inventory\\Models\\Warehouse', 'heroicon-o-archive-box', 'Warehouses', 'Inventory'],
    ['Notifications', 'NotificationRoute', 'App\\Modules\\Notifications\\Models\\NotificationRoute', 'heroicon-o-bell', 'Notification Routes', 'Notifications'],
    ['Oms', 'Order', 'App\\Modules\\Oms\\Models\\Order', 'heroicon-o-shopping-cart', 'Orders', 'Orders'],
    ['Search', 'EmbeddedDocument', 'App\\Modules\\Search\\Models\\EmbeddedDocument', 'heroicon-o-magnifying-glass', 'Embedded Documents', 'Search'],
];

$root = dirname(__DIR__);

foreach ($rows as [$module, $model, $fqcn, $icon, $label, $group]) {
    $resourceDir = "{$root}/app/Modules/{$module}/Filament/Resources/{$model}Resource";
    @mkdir($resourceDir.'/Pages', 0o755, true);

    $resource = <<<PHP
<?php

namespace App\\Modules\\{$module}\\Filament\\Resources;

use App\\Modules\\{$module}\\Filament\\Resources\\{$model}Resource\\Pages;
use {$fqcn};
use Filament\\Forms\\Components\\TextInput;
use Filament\\Resources\\Resource;
use Filament\\Schemas\\Schema;
use Filament\\Tables\\Columns\\TextColumn;
use Filament\\Tables\\Table;

class {$model}Resource extends Resource
{
    protected static ?string \$model = {$model}::class;

    protected static string | \BackedEnum | null \$navigationIcon = '{$icon}';

    protected static ?string \$navigationLabel = '{$label}';

    protected static string | \UnitEnum | null \$navigationGroup = '{$group}';

    public static function form(Schema \$schema): Schema
    {
        return \$schema->components([
            TextInput::make('name')->maxLength(255),
        ]);
    }

    public static function table(Table \$table): Table
    {
        return \$table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\\Manage{$model}::route('/'),
        ];
    }
}

PHP;
    file_put_contents("{$root}/app/Modules/{$module}/Filament/Resources/{$model}Resource.php", $resource);

    $page = <<<PHP
<?php

namespace App\\Modules\\{$module}\\Filament\\Resources\\{$model}Resource\\Pages;

use App\\Modules\\{$module}\\Filament\\Resources\\{$model}Resource;
use Filament\\Actions\\CreateAction;
use Filament\\Resources\\Pages\\ManageRecords;

class Manage{$model} extends ManageRecords
{
    protected static string \$resource = {$model}Resource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

PHP;
    file_put_contents("{$resourceDir}/Pages/Manage{$model}.php", $page);

    echo "Wrote {$module}/{$model}Resource\n";
}
