
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->enum('transaction_type', [
                'stock_in',
                'stock_out',
                'adjustment',
            ]);

            $table->decimal('quantity', 12, 2);

            $table->decimal('stock_before', 12, 2);
            $table->decimal('stock_after', 12, 2);

            $table->string('source', 150)->nullable();
            $table->string('reference_number', 100)->nullable();

            $table->foreignId('distribution_id')
                ->nullable()
                ->constrained('distributions')
                ->nullOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(['item_id', 'transaction_type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
