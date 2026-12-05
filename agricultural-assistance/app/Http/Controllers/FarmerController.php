<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $query = Farmer::with('user');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            // Split the search phrase into individual words.
            $searchTerms = preg_split('/\s+/', $search);

            $query->where(function ($q) use ($search, $searchTerms) {

                $q->where('farmer_code', 'like', "%{$search}%")
                    ->orWhere('rsbsa_number', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('barangay', 'like', "%{$search}%");

                // Match the complete name.
                $q->orWhereRaw(
                    "TRIM(CONCAT_WS(' ', first_name, middle_name, last_name, suffix)) LIKE ?",
                    ["%{$search}%"]
                );

                // Also match individual name words in any name column.
                $q->orWhere(function ($nameQuery) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $nameQuery->where(function ($wordQuery) use ($term) {
                            $wordQuery->where('first_name', 'like', "%{$term}%")
                                ->orWhere('middle_name', 'like', "%{$term}%")
                                ->orWhere('last_name', 'like', "%{$term}%")
                                ->orWhere('suffix', 'like', "%{$term}%");
                        });
                    }
                });
            });
        }

        if ($request->filled('registration_type')) {
            $query->where('registration_type', $request->registration_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('barangay')) {
            $query->where('barangay', $request->barangay);
        }

        $farmers = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $barangays = Farmer::whereNotNull('barangay')
            ->where('barangay', '!=', '')
            ->distinct()
            ->orderBy('barangay')
            ->pluck('barangay');

        return view('farmers.index', compact('farmers', 'barangays'));
    }

    public function create()
    {
        return view('farmers.create');
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $request->merge([
            'email' => trim((string) $request->input('email', '')) ?: null,
            'contact_number' => trim((string) $request->input('contact_number', '')) ?: null,
            'rsbsa_number' => trim((string) $request->input('rsbsa_number', '')) ?: null,
        ]);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'sex' => ['nullable', Rule::in(['Male', 'Female'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'contact_number' => [
                'nullable',
                'regex:/^09\d{9}$/',
                'unique:users,phone',
                'unique:farmers,contact_number',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
                'unique:farmers,email',
            ],
            'barangay' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'farm_location' => ['nullable', 'string', 'max:255'],
            'farm_area' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:99999999.99',
            ],
            'farm_area_unit' => ['nullable', 'string', 'max:30'],
            'farm_type' => ['nullable', 'string', 'max:100'],
            'rsbsa_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('farmers', 'rsbsa_number'),
            ],
        ]);

        $validated['farmer_code'] = $this->generateFarmerCode();
        $validated['registration_type'] = 'walk_in';
        $validated['status'] = 'active';
        $validated['user_id'] = null;

        $farmer = Farmer::create($validated);

        $activityLogger->log(
            'created',
            'Farmer Management',
            "Registered walk-in beneficiary {$farmer->farmer_code}: {$farmer->first_name} {$farmer->last_name}.",
            $farmer
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Walk-in beneficiary registered successfully.');
    }

    public function edit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

   
public function update(Request $request, Farmer $farmer, ActivityLogger $activityLogger)
{
    // Load the linked account, if this is a registered Farmer.
    $farmer->load('user');
    $linkedUser = $farmer->user;

    $request->merge([
        'contact_number' => trim((string) $request->input('contact_number', '')) ?: null,
        'rsbsa_number' => trim((string) $request->input('rsbsa_number', '')) ?: null,
        'email' => trim((string) $request->input('email', '')) ?: null,
    ]);

    // Registered Farmers must retain a valid, unique login email.
    // Walk-in beneficiaries may leave their email blank.
    $emailRules = $linkedUser
        ? [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($linkedUser->id),
        ]
        : [
            'nullable',
            'email',
            'max:255',
            'unique:users,email',
            Rule::unique('farmers', 'email')->ignore($farmer->id),
        ];

    $validated = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'middle_name' => ['nullable', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'suffix' => ['nullable', 'string', 'max:20'],
        'sex' => ['nullable', Rule::in(['Male', 'Female'])],
        'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
        'contact_number' => [
            'nullable',
            'regex:/^09\d{9}$/',
            Rule::unique('users', 'phone')
                ->ignore($linkedUser?->id),
            Rule::unique('farmers', 'contact_number')
                ->ignore($farmer->id),
        ],
        'email' => $emailRules,
        'barangay' => ['nullable', 'string', 'max:100'],
        'address' => ['nullable', 'string', 'max:255'],
        'farm_location' => ['nullable', 'string', 'max:255'],
        'farm_area' => [
            'nullable',
            'numeric',
            'decimal:0,2',
            'min:0',
            'max:99999999.99',
        ],
        'farm_area_unit' => ['nullable', 'string', 'max:30'],
        'farm_type' => ['nullable', 'string', 'max:100'],
        'rsbsa_number' => [
            'nullable',
            'string',
            'max:50',
            Rule::unique('farmers', 'rsbsa_number')->ignore($farmer->id),
        ],
        'status' => ['required', Rule::in(['active', 'inactive'])],
    ]);

    // Only a change to the linked account's email requires re-verification.
    $requiresVerification = $linkedUser
        && $linkedUser->email !== $validated['email'];

    // Update the Farmer profile and linked account together.
    DB::transaction(function () use (
        $farmer,
        $linkedUser,
        $validated,
        $requiresVerification
    ) {
        $farmer->update($validated);

        if ($linkedUser) {
            $linkedUser->email = $validated['email'];

            if ($requiresVerification) {
                $linkedUser->email_verified_at = null;
            }

            $linkedUser->save();
        }
    });

    $farmer->refresh();

    $activityLogger->log(
        'updated',
        'Farmer Management',
        "Updated farmer or beneficiary record {$farmer->farmer_code}: {$farmer->first_name} {$farmer->last_name}.",
        $farmer
    );

    // Send verification only after the database transaction succeeds.
    if ($requiresVerification) {
        $linkedUser->sendEmailVerificationNotification();
    }

    $message = $requiresVerification
        ? 'Farmer record updated. A verification email has been sent to the new email address.'
        : 'Farmer or beneficiary record updated successfully.';

    return redirect()
        ->route($this->indexRoute())
        ->with('success', $message);
}

    public function toggleStatus(Farmer $farmer, ActivityLogger $activityLogger)
    {
        $farmer->status = $farmer->status === 'active'
            ? 'inactive'
            : 'active';

        $farmer->save();

        $activityLogger->log(
            $farmer->status === 'active' ? 'activated' : 'deactivated',
            'Farmer Management',
            "Farmer or beneficiary {$farmer->farmer_code} was {$farmer->status}.",
            $farmer
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Beneficiary status updated successfully.');
    }

    private function indexRoute(): string
{
    return match (auth()->user()->role) {
        'administrator' => 'admin.farmers.index',
        'chief' => 'chief.farmers.index',
        default => 'staff.farmers.index',
    };
}

    private function generateFarmerCode(): string
    {
        do {
            $code = 'FRM-' . strtoupper(Str::random(8));
        } while (Farmer::where('farmer_code', $code)->exists());

        return $code;
    }
}
