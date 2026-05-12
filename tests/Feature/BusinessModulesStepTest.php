<?php

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Policies\CatalogModelPolicy;
use App\Modules\Crm\Models\Contact;
use App\Modules\Crm\Policies\CrmModelPolicy;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Helpdesk\Models\Ticket;
use App\Modules\Helpdesk\Policies\HelpdeskModelPolicy;
use App\Modules\Inventory\Models\Warehouse;
use App\Modules\Inventory\Policies\InventoryModelPolicy;
use App\Modules\Inventory\Services\StockLedger;
use App\Modules\Notifications\Models\NotificationRoute;
use App\Modules\Notifications\Policies\NotificationsModelPolicy;
use App\Modules\Oms\Models\Order;
use App\Modules\Oms\Policies\OmsModelPolicy;
use App\Modules\Oms\Services\RefundService;
use App\Modules\Shipping\Models\Shipment;
use App\Modules\Shipping\Policies\ShippingModelPolicy;
use App\Modules\Shipping\Services\CarrierGateway;
use App\Modules\Webhooks\Models\WebhookEndpoint;
use App\Modules\Webhooks\Policies\WebhooksModelPolicy;
use App\Modules\Webhooks\Services\InboundWebhookRecorder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

function step8_makeTenantUser(): array
{
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Step8 Tenant',
        'slug' => 'step8-'.Str::lower(Str::random(6)),
    ]);

    $user = User::query()->withoutGlobalScopes()->create([
        'name' => 'Step8 User',
        'email' => Str::lower(Str::random(8)).'@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenant->id,
    ]);

    app(TenantContext::class)->set($tenant);

    return [$tenant, $user];
}

it('records inventory stock balances from stock movements', function (): void {
    [$tenant] = step8_makeTenantUser();

    $warehouse = Warehouse::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Main Warehouse',
        'status' => 'active',
    ]);

    $ledger = app(StockLedger::class);
    $ledger->record('SKU-001', 10, 'received', ['warehouse_id' => $warehouse->id]);
    $ledger->record('SKU-001', -3, 'sold', ['warehouse_id' => $warehouse->id]);

    $this->assertDatabaseHas('inventory_stocks', [
        'tenant_id' => $tenant->id,
        'warehouse_id' => $warehouse->id,
        'sku' => 'SKU-001',
        'quantity' => 7,
    ]);
});

it('issues refunds and updates order status in oms', function (): void {
    [$tenant] = step8_makeTenantUser();

    $order = Order::query()->create([
        'tenant_id' => $tenant->id,
        'name' => 'Order-100',
        'status' => 'paid',
        'data' => ['total' => 100],
    ]);

    $refunds = app(RefundService::class);
    $refunds->issue($order, 40, null, ['reference' => 'rf-1']);

    expect($order->fresh()->status)->toBe('partially_refunded');

    $refunds->issue($order->fresh(), 60, null, ['reference' => 'rf-2']);

    expect($order->fresh()->status)->toBe('refunded');
});

it('routes shipping quotes to shippo and easypost adapters', function (): void {
    step8_makeTenantUser();

    $gateway = app(CarrierGateway::class);

    $shippoQuote = $gateway->quote(['carrier' => 'shippo', 'declared_value' => 100]);
    $easyPostQuote = $gateway->quote(['carrier' => 'easypost', 'weight_kg' => 2]);

    expect($shippoQuote['carrier'])->toBe('shippo')
        ->and($easyPostQuote['carrier'])->toBe('easypost')
        ->and($shippoQuote['amount'])->toBeGreaterThan(0)
        ->and($easyPostQuote['amount'])->toBeGreaterThan(0);
});

it('stores inbound webhook events and marks them processed', function (): void {
    [$tenant] = step8_makeTenantUser();

    $recorder = app(InboundWebhookRecorder::class);
    $event = $recorder->record('invoice.paid', ['invoice_id' => 'inv_123'], 'sig-x', 'stripe');
    $processed = $recorder->markProcessed($event);

    expect($processed->tenant_id)->toBe($tenant->id)
        ->and($processed->status)->toBe('processed')
        ->and($processed->processed_at)->not->toBeNull();
});

it('registers policy coverage for business module models', function (): void {
    step8_makeTenantUser();

    expect(Gate::getPolicyFor(Contact::class))->toBeInstanceOf(CrmModelPolicy::class)
        ->and(Gate::getPolicyFor(Product::class))->toBeInstanceOf(CatalogModelPolicy::class)
        ->and(Gate::getPolicyFor(Order::class))->toBeInstanceOf(OmsModelPolicy::class)
        ->and(Gate::getPolicyFor(Warehouse::class))->toBeInstanceOf(InventoryModelPolicy::class)
        ->and(Gate::getPolicyFor(Shipment::class))->toBeInstanceOf(ShippingModelPolicy::class)
        ->and(Gate::getPolicyFor(Ticket::class))->toBeInstanceOf(HelpdeskModelPolicy::class)
        ->and(Gate::getPolicyFor(NotificationRoute::class))->toBeInstanceOf(NotificationsModelPolicy::class)
        ->and(Gate::getPolicyFor(WebhookEndpoint::class))->toBeInstanceOf(WebhooksModelPolicy::class);
});
