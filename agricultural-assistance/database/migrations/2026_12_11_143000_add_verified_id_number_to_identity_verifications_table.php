<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('identity_verifications', function (Blueprint $table) {
            $table->text('verified_id_number')->nullable();
            $table->char('verified_id_number_hmac', 64)
                ->nullable()
                ->unique();
        });
    }

    public function down(): void
    {
        Schema::table('identity_verifications', function (Blueprint $table) {
            $table->dropUnique([
                'identity_verifications_verified_id_number_hmac_unique',
            ]);
            $table->dropColumn([
                'verified_id_number',
                'verified_id_number_hmac',
            ]);
        });
    }
};
