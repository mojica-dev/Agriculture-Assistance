<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->string('rsbsa_number', 50)
                ->nullable()
                ->unique()
                ->after('farm_type');
        });
    }

    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropUnique(['rsbsa_number']);
            $table->dropColumn('rsbsa_number');
        });
    }
};
