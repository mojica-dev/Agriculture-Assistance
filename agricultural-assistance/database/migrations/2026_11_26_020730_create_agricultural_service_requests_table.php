<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agricultural_service_requests', function (Blueprint $table) {
            $table->id();

            $table->string('request_code', 50)->unique();

            $table->foreignId('farmer_id')
                ->constrained('farmers')
                ->restrictOnDelete();

            $table->foreignId('agricultural_service_id')
                ->constrained('agricultural_services')
                ->restrictOnDelete();

            $table->enum('machinery_type', [
                'four_wheel_tractor',
                'hand_tractor',
                'auger',
            ])->nullable();

            $table->enum('request_type', [
                'online',
                'walk_in',
            ])->default('online');

            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'rejected',
                'fulfilled',
                'cancelled',
            ])->default('pending');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_remarks')->nullable();

            $table->timestamps();

            $table->index(['farmer_id', 'status']);
            $table->index(
                ['agricultural_service_id', 'created_at'],
                'service_requests_service_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agricultural_service_requests');
    }
};