
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();

            $table->string('distribution_code', 50)->unique();

            $table->foreignId('farmer_id')
                ->constrained('farmers')
                ->restrictOnDelete();

            $table->foreignId('assistance_request_id')
                ->nullable()
                ->constrained('assistance_requests')
                ->restrictOnDelete();

            $table->date('release_date');

            $table->foreignId('released_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('remarks')->nullable();
            $table->string('receipt_reference', 100)->nullable();

            $table->timestamps();

            $table->index(['farmer_id', 'release_date']);
        });

        Schema::create('distribution_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('distribution_id')
                ->constrained('distributions')
                ->restrictOnDelete();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->decimal('quantity_released', 12, 2);

            $table->timestamps();

            $table->unique(
                ['distribution_id', 'item_id'],
                'distribution_item_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribution_items');
        Schema::dropIfExists('distributions');
    }
};
