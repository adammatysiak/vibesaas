<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['contacts', 'companies', 'deals', 'products', 'orders', 'tickets', 'notification_routes', 'custom_field_definitions'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
                $table->string('name')->nullable();
                $table->string('status')->nullable();
                $table->json('data')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
            if (DB::getDriverName() === 'pgsql') {
                DB::statement("ALTER TABLE {$name} ENABLE ROW LEVEL SECURITY");
                DB::statement("CREATE POLICY {$name}_tenant_isolation ON {$name} USING (tenant_id::text = current_setting('app.current_tenant', true))");
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse(['contacts', 'companies', 'deals', 'products', 'orders', 'tickets', 'notification_routes', 'custom_field_definitions']) as $name) {
            Schema::dropIfExists($name);
        }
    }
};
