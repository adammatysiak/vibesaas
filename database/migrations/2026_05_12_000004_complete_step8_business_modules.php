<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables that must enforce tenant RLS after step 8.
     *
     * @var list<string>
     */
    private const TABLES_WITH_TENANT_RLS = [
        'warehouses',
        'stock_movements',
        'shipments',
        'webhook_endpoints',
        'webhook_deliveries',
        'crm_pipelines',
        'crm_activities',
        'catalog_channels',
        'product_variants',
        'product_prices',
        'order_payments',
        'order_refunds',
        'inventory_stocks',
        'ticket_slas',
        'webhook_inbound_events',
    ];

    public function up(): void
    {
        Schema::create('crm_pipelines', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('active');
            $table->unsignedInteger('position')->default(0);
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'position']);
        });

        Schema::create('crm_activities', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('name');
            $table->string('status')->default('recorded');
            $table->timestamp('occurred_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'subject_type', 'subject_id'], 'crm_activities_subject_index');
        });

        Schema::create('catalog_channels', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('active');
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name');
            $table->string('sku')->nullable();
            $table->string('status')->default('active');
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'product_id', 'sku']);
        });

        Schema::create('product_prices', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->foreignId('channel_id')->nullable()->constrained('catalog_channels')->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('status')->default('active');
            $table->decimal('amount', 12, 2)->default(0);
            $table->char('currency', 3)->default('USD');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'product_id', 'variant_id'], 'product_prices_lookup_index');
        });

        Schema::create('order_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('status')->default('captured');
            $table->decimal('amount', 12, 2)->default(0);
            $table->char('currency', 3)->default('USD');
            $table->timestamp('paid_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
        });

        Schema::create('order_refunds', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('order_payments')->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('amount', 12, 2)->default(0);
            $table->char('currency', 3)->default('USD');
            $table->timestamp('refunded_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_stocks', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('sku');
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->json('data')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'warehouse_id', 'sku'], 'inventory_stocks_unique_sku_per_warehouse');
        });

        if (Schema::hasTable('stock_movements') && ! Schema::hasColumn('stock_movements', 'warehouse_id')) {
            Schema::table('stock_movements', function (Blueprint $table): void {
                $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
                $table->index(['tenant_id', 'warehouse_id'], 'stock_movements_tenant_warehouse_index');
            });
        }

        Schema::create('ticket_slas', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('open');
            $table->timestamp('due_at');
            $table->timestamp('breached_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'ticket_id', 'status']);
        });

        Schema::create('webhook_inbound_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('received');
            $table->string('signature')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->json('payload')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'name', 'status']);
        });

        $this->applyTenantRls();
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            foreach (self::TABLES_WITH_TENANT_RLS as $table) {
                if (! Schema::hasTable($table)) {
                    continue;
                }

                DB::statement("DROP POLICY IF EXISTS {$table}_tenant_isolation ON {$table}");
                DB::statement("ALTER TABLE {$table} NO FORCE ROW LEVEL SECURITY");
                DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY");
            }
        }

        Schema::dropIfExists('webhook_inbound_events');
        Schema::dropIfExists('ticket_slas');
        Schema::dropIfExists('inventory_stocks');
        Schema::dropIfExists('order_refunds');
        Schema::dropIfExists('order_payments');
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('catalog_channels');
        Schema::dropIfExists('crm_activities');
        Schema::dropIfExists('crm_pipelines');
    }

    private function applyTenantRls(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // RLS migration note: step 8 introduces tenant isolation policies for every new business table.
        foreach (self::TABLES_WITH_TENANT_RLS as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'tenant_id')) {
                continue;
            }

            DB::statement("ALTER TABLE {$table} ENABLE ROW LEVEL SECURITY");
            DB::statement("ALTER TABLE {$table} FORCE ROW LEVEL SECURITY");
            DB::statement("DROP POLICY IF EXISTS {$table}_tenant_isolation ON {$table}");
            DB::statement(
                "CREATE POLICY {$table}_tenant_isolation ON {$table} "
                ."USING (tenant_id::text = current_setting('app.current_tenant', true)) "
                ."WITH CHECK (tenant_id::text = current_setting('app.current_tenant', true))"
            );
        }
    }
};
