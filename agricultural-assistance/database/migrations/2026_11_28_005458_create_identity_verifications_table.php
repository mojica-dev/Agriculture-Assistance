<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identity_verifications', function (Blueprint $table) {
            $table->id();

            $table->uuid('verification_code')->unique();
            $table->string('registration_token_hash', 64)->nullable()->unique();

            // Government-issued ID information
            $table->string('id_type', 30);
            $table->string('id_image_path')->nullable();
            $table->char('id_image_sha256', 64)->nullable();

            // OCR results
            $table->string('ocr_status', 30)->default('pending');
            $table->text('extracted_text')->nullable();
            $table->unsignedInteger('ocr_word_count')->nullable();
            $table->decimal('ocr_readability_score', 6, 2)->nullable();
            $table->text('extracted_full_name')->nullable();
            $table->text('extracted_birth_date')->nullable();
            $table->text('extracted_address')->nullable();
            $table->text('extracted_id_number')->nullable();
            $table->text('extracted_expiration_date')->nullable();
            $table->decimal('id_readability_score', 6, 3)->nullable();
            $table->string('id_completeness_status', 30)->default('pending');

            // Face comparison results
            $table->string('face_match_status', 30)->default('pending');
            $table->decimal('face_match_score', 8, 6)->nullable();
            $table->decimal('face_match_threshold', 8, 6)->nullable();

            // Overall verification lifecycle
            $table->string('status', 30)->default('pending');
            $table->text('failure_reason')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identity_verifications');
    }
};
