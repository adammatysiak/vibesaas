<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'organizations',
        'activity_logs',
        'embedded_documents',
        'ai_agent_runs',
        'tenant_ai_credentials',
        'mutation_approvals',
        'usage_events',
        'outbox_events',
        'tenant_invitations',
        'magic_login_tokens',
        'billing_plans',
        'billing_meters',
        'automation_workflows',
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (self::TABLES as $table) {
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

        // Tighten the existing business policies with WITH CHECK + FORCE.
        foreach (['contacts', 'companies', 'deals', 'products', 'orders', 'tickets', 'notification_routes', 'custom_field_definitions'] as $table) {
            DB::statement("ALTER TABLE {$table} FORCE ROW LEVEL SECURITY");
            DB::statement("DROP POLICY IF EXISTS {$table}_tenant_isolation ON {$table}");
            DB::statement(
                "CREATE POLICY {$table}_tenant_isolation ON {$table} "
                ."USING (tenant_id::text = current_setting('app.current_tenant', true)) "
                ."WITH CHECK (tenant_id::text = current_setting('app.current_tenant', true))"
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach ([...self::TABLES, 'contacts', 'companies', 'deals', 'products', 'orders', 'tickets', 'notification_routes', 'custom_field_definitions'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::statement("DROP POLICY IF EXISTS {$table}_tenant_isolation ON {$table}");
            DB::statement("ALTER TABLE {$table} NO FORCE ROW LEVEL SECURITY");
            DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY");
        }
    }
};
