<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE assistance_requests
            MODIFY status ENUM(
                'pending',
                'under_review',
                'pending_stock',
                'approved',
                'rejected',
                'partially_fulfilled',
                'fulfilled',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE assistance_requests
            SET status = 'pending'
            WHERE status = 'pending_stock'
        ");

        DB::statement("
            ALTER TABLE assistance_requests
            MODIFY status ENUM(
                'pending',
                'under_review',
                'approved',
                'rejected',
                'partially_fulfilled',
                'fulfilled',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};
