<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('endpoint_id')->constrained('webhook_endpoints')->cascadeOnDelete();
            $table->string('event');
            $table->json('payload');
            $table->string('signature', 128);
            $table->string('status')->default('pending'); // pending|delivered|failed|dead
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedSmallInteger('response_status')->nullable();
            $table->text('response_body')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamp('available_at')->nullable()->index();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'available_at']);
            $table->index(['endpoint_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE webhook_deliveries ENABLE ROW LEVEL SECURITY');
            DB::statement('ALTER TABLE webhook_deliveries FORCE ROW LEVEL SECURITY');
            DB::statement('DROP POLICY IF EXISTS webhook_deliveries_tenant_isolation ON webhook_deliveries');
            DB::statement(
                'CREATE POLICY webhook_deliveries_tenant_isolation ON webhook_deliveries '
                ."USING (tenant_id::text = current_setting('app.current_tenant', true)) "
                ."WITH CHECK (tenant_id::text = current_setting('app.current_tenant', true))"
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_deliveries');
    }
};
