<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('i18n_translation_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_locale', 5)->default('en');
            $table->json('target_locales');
            $table->json('keys');
            $table->json('proposals');
            $table->json('approved_locales')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // RLS migration note: translation review queue is tenant-isolated.
        DB::statement('ALTER TABLE i18n_translation_reviews ENABLE ROW LEVEL SECURITY');
        DB::statement('ALTER TABLE i18n_translation_reviews FORCE ROW LEVEL SECURITY');
        DB::statement('DROP POLICY IF EXISTS i18n_translation_reviews_tenant_isolation ON i18n_translation_reviews');
        DB::statement(
            "CREATE POLICY i18n_translation_reviews_tenant_isolation ON i18n_translation_reviews "
            ."USING (tenant_id::text = current_setting('app.current_tenant', true)) "
            ."WITH CHECK (tenant_id::text = current_setting('app.current_tenant', true))"
        );
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql' && Schema::hasTable('i18n_translation_reviews')) {
            DB::statement('DROP POLICY IF EXISTS i18n_translation_reviews_tenant_isolation ON i18n_translation_reviews');
            DB::statement('ALTER TABLE i18n_translation_reviews NO FORCE ROW LEVEL SECURITY');
            DB::statement('ALTER TABLE i18n_translation_reviews DISABLE ROW LEVEL SECURITY');
        }

        Schema::dropIfExists('i18n_translation_reviews');
    }
};
