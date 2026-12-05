
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assistance_requests', function (Blueprint $table) {
            $table->id();

            $table->string('request_code', 50)->unique();

            $table->foreignId('farmer_id')
                ->constrained('farmers')
                ->restrictOnDelete();

            $table->foreignId('program_id')
                ->nullable()
                ->constrained('assistance_programs')
                ->nullOnDelete();

            $table->text('purpose')->nullable();
            $table->date('request_date');

            $table->enum('request_type', [
                'online',
                'walk_in',
            ])->default('online');

            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'rejected',
                'partially_fulfilled',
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
            $table->index(['request_date', 'status']);
        });

        Schema::create('assistance_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assistance_request_id')
                ->constrained('assistance_requests')
                ->restrictOnDelete();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->decimal('quantity_requested', 12, 2);
            $table->decimal('quantity_approved', 12, 2)->default(0);

            $table->string('remarks', 255)->nullable();

            $table->timestamps();

            $table->unique(
                ['assistance_request_id', 'item_id'],
                'request_item_unique'
            );
        });

        Schema::create('request_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assistance_request_id')
                ->constrained('assistance_requests')
                ->restrictOnDelete();

            $table->string('previous_status', 40)->nullable();
            $table->string('new_status', 40);

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['assistance_request_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_status_histories');
        Schema::dropIfExists('assistance_request_items');
        Schema::dropIfExists('assistance_requests');
    }
};
