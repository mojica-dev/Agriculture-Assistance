<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('identity_verifications', 'farmer_id')) {
            Schema::table('identity_verifications', function (Blueprint $table) {
                $table->foreignId('farmer_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('farmers')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('identity_verifications', 'farmer_id')) {
            Schema::table('identity_verifications', function (Blueprint $table) {
                $table->dropForeign(['farmer_id']);
                $table->dropColumn('farmer_id');
            });
        }
    }
};