<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display and search user accounts.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the account creation form.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Save a new user account.
     */
    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $request->merge([
            'phone' => trim((string) $request->input('phone', '')) ?: null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => [
                'nullable',
                'regex:/^09\d{9}$/',
                'unique:users,phone',
                'unique:farmers,contact_number',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in([
                    'farmer',
                    'staff',
                    'chief',
                    'administrator',
                ]),
            ],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user = User::create($validated);

        $activityLogger->log(
            'created',
            'User Management',
            "Created user account for {$user->name} ({$user->email}), with role {$user->role}.",
            $user
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    /**
     * Show the account editing form.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user account.
     */

    public function update(
        Request $request,
        User $user,
        ActivityLogger $activityLogger
    ) {
        $request->merge([
            'phone' => trim((string) $request->input('phone', '')) ?: null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'regex:/^09\d{9}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
                Rule::unique('farmers', 'contact_number')
                    ->ignore($user->farmer?->id),
            ],
            'role' => [
                'required',
                Rule::in([
                    'farmer',
                    'staff',
                    'chief',
                    'administrator',
                ]),
            ],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Prevent an administrator from accidentally locking themselves out.
        if (
            $user->id === $request->user()->id &&
            (
                $validated['role'] !== $user->role ||
                $validated['status'] !== 'active'
            )
        ) {
            return back()->withErrors([
                'role' => 'You cannot change your own role or deactivate your own account.',
            ])->withInput();
        }

        // Check whether the email address has changed.
        $emailChanged = $user->email !== $validated['email'];

        // Require verification when the updated account is a Farmer
        // and its email address has changed.
        $requiresVerification = $emailChanged
            && $validated['role'] === User::ROLE_FARMER;

        if ($requiresVerification) {
            $user->email_verified_at = null;
        }

        if (isset($validated['password']) && $validated['password'] !== '') {
            $user->password = $validated['password'];
        }

        unset($validated['password']);

        $user->update($validated);

        $activityLogger->log(
            'updated',
            'User Management',
            "Updated account details for {$user->name} ({$user->email}).",
            $user
        );

        // Send a verification link to the Farmer's new email address.
        if ($requiresVerification) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }


    /**
     * Activate or deactivate a user account.
     */
    public function toggleStatus(
        User $user,
        ActivityLogger $activityLogger
    ) {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->status = $user->status === 'active'
            ? 'inactive'
            : 'active';

        $user->save();

        $action = $user->status === 'active'
            ? 'activated'
            : 'deactivated';

        $activityLogger->log(
            $action,
            'User Management',
            "User account {$user->name} ({$user->email}) was {$action}.",
            $user
        );

        return back()->with(
            'success',
            'User account status updated successfully.'
        );
    }
}
