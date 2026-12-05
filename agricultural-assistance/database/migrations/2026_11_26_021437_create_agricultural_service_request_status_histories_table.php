<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agricultural_service_request_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agricultural_service_request_id');

            $table->foreign('agricultural_service_request_id', 'service_request_history_request_fk')
                ->references('id')
                ->on('agricultural_service_requests')
                ->restrictOnDelete();

            $table->string('previous_status', 40)->nullable();
            $table->string('new_status', 40);

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(
                ['agricultural_service_request_id', 'created_at'],
                'service_request_history_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agricultural_service_request_status_histories');
    }
};