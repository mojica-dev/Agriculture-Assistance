
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('farmer_code', 30)->unique();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('suffix', 20)->nullable();

            $table->string('sex', 20)->nullable();
            $table->date('birth_date')->nullable();

            $table->string('contact_number', 30)->nullable();
            $table->string('email')->nullable();

            $table->string('barangay', 100)->nullable();
            $table->string('address', 255)->nullable();

            $table->string('farm_location', 255)->nullable();
            $table->decimal('farm_area', 10, 2)->nullable();
            $table->string('farm_area_unit', 30)->nullable();
            $table->string('farm_type', 100)->nullable();

            $table->enum('registration_type', [
                'registered',
                'walk_in',
            ])->default('registered');

            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active');

            $table->timestamps();

            $table->index(['last_name', 'first_name']);
            $table->index('barangay');
            $table->index('registration_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
