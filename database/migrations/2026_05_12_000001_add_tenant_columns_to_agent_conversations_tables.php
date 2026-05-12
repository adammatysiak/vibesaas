<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('agent_conversations', 'tenant_id')) {
            Schema::table('agent_conversations', function (Blueprint $table) {
                $table->foreignUuid('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
                $table->index(['tenant_id', 'user_id', 'updated_at'], 'agent_conversations_tenant_user_updated_idx');
            });
        }

        if (! Schema::hasColumn('agent_conversation_messages', 'tenant_id')) {
            Schema::table('agent_conversation_messages', function (Blueprint $table) {
                $table->foreignUuid('tenant_id')->nullable()->after('conversation_id')->constrained()->nullOnDelete();
                $table->index(['tenant_id', 'conversation_id'], 'agent_messages_tenant_conversation_idx');
            });
        }

        $tenantByConversation = DB::table('agent_conversations')
            ->pluck('tenant_id', 'id')
            ->all();

        DB::table('agent_conversation_messages')
            ->select(['id', 'conversation_id'])
            ->whereNull('tenant_id')
            ->orderBy('id')
            ->chunk(200, function ($rows) use ($tenantByConversation): void {
                foreach ($rows as $row) {
                    $tenantId = $tenantByConversation[$row->conversation_id] ?? null;
                    if ($tenantId === null) {
                        continue;
                    }

                    DB::table('agent_conversation_messages')
                        ->where('id', $row->id)
                        ->update(['tenant_id' => $tenantId]);
                }
            });

        if (DB::getDriverName() === 'pgsql') {
            foreach (['agent_conversations', 'agent_conversation_messages'] as $table) {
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
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            foreach (['agent_conversations', 'agent_conversation_messages'] as $table) {
                DB::statement("DROP POLICY IF EXISTS {$table}_tenant_isolation ON {$table}");
                DB::statement("ALTER TABLE {$table} NO FORCE ROW LEVEL SECURITY");
                DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY");
            }
        }

        if (Schema::hasColumn('agent_conversation_messages', 'tenant_id')) {
            Schema::table('agent_conversation_messages', function (Blueprint $table) {
                $table->dropIndex('agent_messages_tenant_conversation_idx');
                $table->dropConstrainedForeignId('tenant_id');
            });
        }

        if (Schema::hasColumn('agent_conversations', 'tenant_id')) {
            Schema::table('agent_conversations', function (Blueprint $table) {
                $table->dropIndex('agent_conversations_tenant_user_updated_idx');
                $table->dropConstrainedForeignId('tenant_id');
            });
        }
    }
};

