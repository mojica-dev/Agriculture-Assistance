<?php

    namespace App\Http\Controllers;

    use App\Models\Farmer;
    use App\Models\IdentityVerification;
    use App\Models\User;
    use App\Services\ActivityLogger;
    use App\Services\IdentityNumberService;
    use App\Services\IdentityVerificationAttemptService;
    use Illuminate\Auth\Events\Registered;
    use Illuminate\Database\QueryException;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Str;
    use Illuminate\Validation\ValidationException;

    class AuthController extends Controller
    {
        public function showLogin()
        {
            return view('auth.login');
        }

        public function showRegister()
        {
            return view('auth.register');
        }

        public function register(
            Request $request,
            ActivityLogger $activityLogger,
            IdentityNumberService $identityNumberService
        ) {
            $rsbsaNumber = trim((string) $request->input('rsbsa_number', ''));
            $barangay = trim((string) $request->input('barangay', ''));
            $phone = trim((string) $request->input('phone', ''));
            $idNumber = trim((string) $request->input('id_number', ''));

            $request->merge([
                'rsbsa_number' => $rsbsaNumber !== '' ? $rsbsaNumber : null,
                'barangay' => $barangay !== '' ? $barangay : null,
                'phone' => $phone !== '' ? $phone : null,
                'id_number' => $idNumber,
            ]);

            $validated = $request->validate([
                'registration_token' => [
                    'required',
                    'string',
                    'size:64',
                ],
                'confirm_ocr_information' => ['required', 'accepted'],
                'id_number' => ['required', 'string', 'max:100'],
                'first_name' => ['required', 'string', 'max:100'],
                'middle_name' => ['nullable', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'phone' => [
                    'nullable',
                    'regex:/^09\d{9}$/',
                    'unique:users,phone',
                    'unique:farmers,contact_number',
                ],
                'barangay' => ['nullable', 'string', 'max:255'],
                'birth_date' => ['nullable', 'date_format:Y-m-d'],
                'sex' => ['nullable', 'in:Male,Female'],
                'address' => ['nullable', 'string', 'max:255'],
                'rsbsa_number' => [
                    'nullable',
                    'string',
                    'max:50',
                    'unique:farmers,rsbsa_number',
                ],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $registrationTokenHash = hash(
                'sha256',
                $validated['registration_token']
            );

            $idType = IdentityVerification::where(
                'registration_token_hash',
                $registrationTokenHash
            )->value('id_type');

            if (!is_string($idType)) {
                throw ValidationException::withMessages([
                    'registration_token' => 'Identity verification is invalid, incomplete, expired, or has already been used. Please complete identity verification again.',
                ]);
            }

            $normalizedIdNumber = $identityNumberService->normalize(
                $validated['id_number']
            );

            if (
                strlen($normalizedIdNumber) < 4 ||
                strlen($normalizedIdNumber) > 64
            ) {
                throw ValidationException::withMessages([
                    'id_number' => 'Enter the ID number as shown on your government-issued ID.',
                ]);
            }

            $idNumberFingerprint = $identityNumberService->fingerprint(
                $idType,
                $normalizedIdNumber
            );

            try {
                $user = DB::transaction(function () use (
                    $validated,
                    $registrationTokenHash,
                    $idType,
                    $normalizedIdNumber,
                    $idNumberFingerprint,
                    $identityNumberService
                ) {
                    $verification = IdentityVerification::where(
                        'registration_token_hash',
                        $registrationTokenHash
                    )
                        ->lockForUpdate()
                        ->first();

                    if (
                        !$verification ||
                        $verification->id_type !== $idType ||
                        $verification->status !== 'verified' ||
                        $verification->ocr_status !== 'completed' ||
                        $verification->id_completeness_status !== 'needs_review' ||
                        $verification->face_match_status !== 'matched' ||
                        !$verification->verified_at ||
                        !$verification->expires_at ||
                        $verification->expires_at->isPast()
                    ) {
                        throw ValidationException::withMessages([
                            'registration_token' => 'Identity verification is invalid, incomplete, expired, or has already been used. Please complete identity verification again.',
                        ]);
                    }

                    if (
                        $identityNumberService->isAlreadyRegistered(
                            $verification->id_type,
                            $normalizedIdNumber,
                            $verification->id
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'id_number' => 'This ID number is already associated with a registered account. If you believe this is a mistake, contact the Lipa City Agriculture Office.',
                        ]);
                    }

                    $fullName = trim(implode(' ', array_filter([
                        $validated['first_name'],
                        $validated['middle_name'] ?? null,
                        $validated['last_name'],
                    ])));

                    $user = User::create([
                        'name' => $fullName,
                        'email' => $validated['email'],
                        'password' => $validated['password'],
                        'phone' => $validated['phone'] ?? null,
                        'role' => User::ROLE_FARMER,
                        'status' => 'active',
                    ]);

                    $farmer = Farmer::create([
                        'user_id' => $user->id,
                        'farmer_code' => 'FRM-' . strtoupper(Str::random(8)),
                        'first_name' => $validated['first_name'],
                        'middle_name' => $validated['middle_name'] ?? null,
                        'last_name' => $validated['last_name'],
                        'contact_number' => $validated['phone'] ?? null,
                        'email' => $validated['email'],
                        'barangay' => $validated['barangay'] ?? null,
                        'birth_date' => $validated['birth_date'] ?? null,
                        'sex' => $validated['sex'] ?? null,
                        'address' => $validated['address'] ?? null,
                        'rsbsa_number' => $validated['rsbsa_number'] ?? null,
                        'registration_type' => 'registered',
                        'status' => 'active',
                    ]);

                    // Store the reviewed identifier encrypted and consume the token atomically.
                    $verification->update([
                        'farmer_id' => $farmer->id,
                        'verified_id_number' => $validated['id_number'],
                        'verified_id_number_hmac' => $idNumberFingerprint,
                        'registration_token_hash' => null,
                    ]);

                    return $user;
                });
            } catch (QueryException $exception) {
                if (
                    $identityNumberService->isAlreadyRegistered(
                        $idType,
                        $normalizedIdNumber
                    )
                ) {
                    throw ValidationException::withMessages([
                        'id_number' => 'This ID number is already associated with a registered account. If you believe this is a mistake, contact the Lipa City Agriculture Office.',
                    ]);
                }

                throw $exception;
            }

            // Reset failed verification attempts only after registration succeeds.
            app(IdentityVerificationAttemptService::class)
                ->resetAfterSuccessfulVerification($request);

            Auth::login($user);

            event(new Registered($user));

            $activityLogger->log(
                'registered',
                'Authentication',
                "Registered a new farmer account for {$user->name} ({$user->email}).",
                $user
            );

            $request->session()->regenerate();

            return redirect()->route('verification.notice');
        }

        public function login(Request $request, ActivityLogger $activityLogger)
        {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);

            $user = User::where('email', $credentials['email'])->first();

            if (!$user || $user->status !== 'active') {
                throw ValidationException::withMessages([
                    'email' => 'The email address or password is incorrect, or the account is inactive.',
                ]);
            }

            if (!Auth::attempt($credentials, $request->boolean('remember'))) {
                throw ValidationException::withMessages([
                    'email' => 'The email address or password is incorrect, or the account is inactive.',
                ]);
            }

            $request->session()->regenerate();

            $request->session()->put('show_login_announcements', true);

            $activityLogger->log(
                'login',
                'Authentication',
                "User {$user->name} ({$user->email}) logged in successfully.",
                $user
            );

            return redirect()->route('dashboard');
        }

        public function logout(Request $request, ActivityLogger $activityLogger)
        {
            $user = Auth::user();

            if ($user) {
                $activityLogger->log(
                    'logout',
                    'Authentication',
                    "User {$user->name} ({$user->email}) logged out successfully.",
                    $user
                );
            }

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home');
        }

        public function redirectToDashboard()
        {
            $user = Auth::user();

            return match ($user->role) {
                User::ROLE_FARMER => redirect()->route('farmer.dashboard'),
                User::ROLE_STAFF => redirect()->route('staff.dashboard'),
                User::ROLE_CHIEF => redirect()->route('chief.dashboard'),
                User::ROLE_ADMINISTRATOR => redirect()->route('admin.dashboard'),
                default => abort(403, 'Your account does not have a valid role.'),
            };
        }
    }
