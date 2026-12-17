<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lead_integration_logs')) {
            return;
        }

        Schema::create('lead_integration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->string('provider', 64)->default('ai_sales_platform');
            $table->string('idempotency_key', 100)->unique();
            $table->string('status', 32)->default('pending');
            $table->unsignedTinyInteger('attempt_count')->default(0);
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->string('external_reference', 120)->nullable();
            $table->json('payload_snapshot')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamp('next_retry_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['lead_id', 'provider'], 'lead_integration_unique_lead_provider');
            $table->index(['provider', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_integration_logs');
    }
};
