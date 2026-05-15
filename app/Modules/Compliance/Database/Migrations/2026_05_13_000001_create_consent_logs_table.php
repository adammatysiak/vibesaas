<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consent_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 120);
            $table->boolean('granted');
            $table->string('ip_address', 64)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('consented_at');
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'category', 'created_at']);
        });

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // RLS migration note: consent logs are tenant-isolated.
        DB::statement('ALTER TABLE consent_logs ENABLE ROW LEVEL SECURITY');
        DB::statement('ALTER TABLE consent_logs FORCE ROW LEVEL SECURITY');
        DB::statement('DROP POLICY IF EXISTS consent_logs_tenant_isolation ON consent_logs');
        DB::statement(
            'CREATE POLICY consent_logs_tenant_isolation ON consent_logs '
            ."USING (tenant_id::text = current_setting('app.current_tenant', true)) "
            ."WITH CHECK (tenant_id::text = current_setting('app.current_tenant', true))"
        );
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql' && Schema::hasTable('consent_logs')) {
            DB::statement('DROP POLICY IF EXISTS consent_logs_tenant_isolation ON consent_logs');
            DB::statement('ALTER TABLE consent_logs NO FORCE ROW LEVEL SECURITY');
            DB::statement('ALTER TABLE consent_logs DISABLE ROW LEVEL SECURITY');
        }

        Schema::dropIfExists('consent_logs');
    }
};
