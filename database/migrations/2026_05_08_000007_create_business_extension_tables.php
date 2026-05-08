<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['warehouses', 'stock_movements', 'shipments', 'webhook_endpoints'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
                $table->string('name')->nullable();
                $table->string('status')->nullable();
                $table->json('data')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(['warehouses', 'stock_movements', 'shipments', 'webhook_endpoints']) as $tableName) {
            Schema::dropIfExists($tableName);
        }
    }
};
