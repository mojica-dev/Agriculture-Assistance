<?php

namespace Tests\Feature;

use App\Models\Farmer;
use App\Models\IdentityVerification;
use App\Models\User;
use App\Services\IdentityNumberService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class IdentityNumberRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('role')->nullable();
            $table->string('status')->nullable();
            $table->string('phone')->nullable();
            $table->string('profile_photo_path')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->unique();
            $table->string('farmer_code')->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('sex')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->string('barangay')->nullable();
            $table->string('address')->nullable();
            $table->string('rsbsa_number')->nullable();
            $table->string('registration_type')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::create('identity_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('verification_code')->unique();
            $table->string('registration_token_hash', 64)->nullable()->unique();
            $table->unsignedBigInteger('farmer_id')->nullable();
            $table->string('id_type');
            $table->string('id_image_path')->nullable();
            $table->char('id_image_sha256', 64)->nullable();
            $table->string('ocr_status')->nullable();
            $table->text('extracted_text')->nullable();
            $table->unsignedInteger('ocr_word_count')->nullable();
            $table->decimal('ocr_readability_score', 6, 2)->nullable();
            $table->text('extracted_full_name')->nullable();
            $table->text('extracted_birth_date')->nullable();
            $table->text('extracted_address')->nullable();
            $table->text('extracted_id_number')->nullable();
            $table->text('extracted_expiration_date')->nullable();
            $table->text('verified_id_number')->nullable();
            $table->char('verified_id_number_hmac', 64)->nullable()->unique();
            $table->decimal('id_readability_score', 6, 3)->nullable();
            $table->string('id_completeness_status')->nullable();
            $table->string('face_match_status')->nullable();
            $table->decimal('face_match_score', 8, 6)->nullable();
            $table->decimal('face_match_threshold', 8, 6)->nullable();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->string('status')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action');
            $table->string('module');
            $table->text('description')->nullable();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('identity_verification_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('session_hash')->unique();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamps();
        });

        Event::fake();
    }

    public function test_duplicate_identifier_is_rejected_after_normalization(): void
    {
        $service = app(IdentityNumberService::class);
        $farmer = $this->createFarmer('existing@example.test');

        $this->createVerification('existing-token', [
            'farmer_id' => $farmer->id,
            'verified_id_number' => 'AB-1234/5678',
            'verified_id_number_hmac' => $service->fingerprint(
                'national_id',
                'AB-1234/5678'
            ),
            'registration_token_hash' => null,
        ]);
        $this->createVerification('new-token');

        $response = $this->from('/register')->post('/register', $this->registrationData(
            'new-token',
            'ab 1234-5678'
        ));

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('id_number');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_legacy_registered_ocr_identifier_is_checked(): void
    {
        $farmer = $this->createFarmer('existing@example.test');

        $this->createVerification('legacy-token', [
            'farmer_id' => $farmer->id,
            'extracted_id_number' => 'PH-9876-5432',
            'registration_token_hash' => null,
        ]);
        $this->createVerification('new-token');

        $response = $this->from('/register')->post('/register', $this->registrationData(
            'new-token',
            'ph 9876 5432'
        ));

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('id_number');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_stores_the_corrected_identifier_encrypted(): void
    {
        $token = 'new-token';
        $verification = $this->createVerification($token, [
            'extracted_id_number' => 'OCR-INCORRECT',
        ]);
        $correctedIdNumber = 'AB-1234/5678';

        $response = $this->post(
            '/register',
            $this->registrationData($token, $correctedIdNumber)
        );

        $response->assertRedirect(route('verification.notice'));

        $verification->refresh();
        $this->assertSame($correctedIdNumber, $verification->verified_id_number);
        $this->assertSame(
            app(IdentityNumberService::class)->fingerprint(
                'national_id',
                $correctedIdNumber
            ),
            $verification->verified_id_number_hmac
        );
        $this->assertNotSame(
            $correctedIdNumber,
            $verification->getRawOriginal('verified_id_number')
        );
        $this->assertNull($verification->registration_token_hash);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_identifier_fingerprints_are_scoped_by_id_type(): void
    {
        $service = app(IdentityNumberService::class);

        $this->assertSame(
            $service->fingerprint('national_id', 'AB-1234/5678'),
            $service->fingerprint('national_id', 'ab 1234-5678')
        );
        $this->assertNotSame(
            $service->fingerprint('national_id', 'AB-1234/5678'),
            $service->fingerprint('passport', 'AB-1234/5678')
        );
    }

    public function test_duplicate_lookup_checks_previous_application_keys(): void
    {
        $service = app(IdentityNumberService::class);
        $farmer = $this->createFarmer('existing@example.test');
        $previousKey = 'base64:' . base64_encode(random_bytes(32));
        $currentKey = 'base64:' . base64_encode(random_bytes(32));

        config([
            'app.key' => $previousKey,
            'app.previous_keys' => [],
        ]);
        $previousFingerprint = $service->fingerprint(
            'national_id',
            'AB-1234/5678'
        );

        $this->createVerification('previous-key-token', [
            'farmer_id' => $farmer->id,
            'verified_id_number' => 'AB-1234/5678',
            'verified_id_number_hmac' => $previousFingerprint,
            'registration_token_hash' => null,
        ]);

        config([
            'app.key' => $currentKey,
            'app.previous_keys' => [$previousKey],
        ]);

        $this->assertTrue(
            $service->isAlreadyRegistered('national_id', 'ab 1234-5678')
        );
    }

    private function createFarmer(string $email): Farmer
    {
        $user = User::create([
            'name' => 'Existing Farmer',
            'email' => $email,
            'password' => 'password123',
            'role' => User::ROLE_FARMER,
            'status' => 'active',
        ]);

        return Farmer::create([
            'user_id' => $user->id,
            'farmer_code' => 'FRM-' . strtoupper(Str::random(8)),
            'first_name' => 'Existing',
            'last_name' => 'Farmer',
            'email' => $email,
            'registration_type' => 'registered',
            'status' => 'active',
        ]);
    }

    private function createVerification(
        string $token,
        array $attributes = []
    ): IdentityVerification {
        return IdentityVerification::create(array_merge([
            'verification_code' => (string) Str::uuid(),
            'id_type' => 'national_id',
            'ocr_status' => 'completed',
            'id_completeness_status' => 'needs_review',
            'face_match_status' => 'matched',
            'status' => 'verified',
            'verified_at' => now(),
            'expires_at' => now()->addMinutes(30),
            'registration_token_hash' => hash(
                'sha256',
                str_pad($token, 64, 'x')
            ),
            'extracted_id_number' => 'AB-1234/5678',
        ], $attributes));
    }

    private function registrationData(string $token, string $idNumber): array
    {
        return [
            'registration_token' => str_pad($token, 64, 'x'),
            'confirm_ocr_information' => '1',
            'id_number' => $idNumber,
            'first_name' => 'New',
            'last_name' => 'Farmer',
            'email' => 'new@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
    }
}
