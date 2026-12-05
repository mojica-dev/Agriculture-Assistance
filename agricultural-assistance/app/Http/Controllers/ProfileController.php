<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    
    //Display the authenticated user's profile.
    
    public function edit(Request $request)
    {
        $user = $request->user();

        if ($user->role === User::ROLE_FARMER) {
            $user->load('farmer');

            abort_unless(
                $user->farmer,
                404,
                'Farmer profile not found.'
            );
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Update permitted profile information.
     */
    public function update(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $user = $request->user();

        if ($user->role === User::ROLE_FARMER) {
            $farmer = $user->farmer()->firstOrFail();

            $request->merge([
                'contact_number' => trim((string) $request->input('contact_number', '')) ?: null,
                'rsbsa_number' => trim((string) $request->input('rsbsa_number', '')) ?: null,
            ]);

            $validated = $request->validate([
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
                'contact_number' => [
                    'nullable',
                    'regex:/^09\d{9}$/',
                    Rule::unique('users', 'phone')->ignore($user->id),
                    Rule::unique('farmers', 'contact_number')->ignore($farmer->id),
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
                    Rule::unique('farmers', 'rsbsa_number')
                        ->ignore($farmer->id),
                ],
            ]);

            $emailChanged = $user->email !== $validated['email'];

            $changes = [];

            $fieldsToUpdate = [
                'email',
                'contact_number',
                'barangay',
                'address',
                'farm_location',
                'farm_area',
                'farm_area_unit',
                'farm_type',
                'rsbsa_number',
            ];

            foreach ($fieldsToUpdate as $field) {
                $oldValue = $farmer->{$field};
                $newValue = $validated[$field] ?? null;

                if ((string) ($oldValue ?? '') !== (string) ($newValue ?? '')) {
                    $changes[$field] = [
                        'old' => $oldValue,
                        'new' => $newValue,
                    ];
                }
            }

            DB::transaction(function () use (
                $farmer,
                $user,
                $validated,
                $emailChanged
            ) {
                $farmer->update($validated);

                $user->email = $validated['email'];
                $user->phone = $validated['contact_number'] ?? null;

                if ($emailChanged) {
                    $user->email_verified_at = null;
                }

                $user->save();
            });

            if (!empty($changes)) {
                $description = 'Farmer updated profile information: '
                    . implode(', ', array_keys($changes))
                    . '. Changes: '
                    . json_encode($changes);

                $activityLogger->log(
                    'updated',
                    'My Profile',
                    $description,
                    $farmer
                );
            }

            if ($emailChanged) {
                $user->sendEmailVerificationNotification();

                return redirect()
                    ->route('verification.notice')
                    ->with(
                        'success',
                        'Your email address was updated. Please verify your new email address.'
                    );
            }

            return back()->with(
                'success',
                'Your profile was updated successfully.'
            );
        }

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
                'string',
                'max:30',
                'regex:/^09\d{9}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        $changes = [];

        foreach (['name', 'email', 'phone'] as $field) {
            $oldValue = $user->{$field};
            $newValue = $validated[$field] ?? null;

            if ((string) ($oldValue ?? '') !== (string) ($newValue ?? '')) {
                $changes[$field] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        if (!empty($changes)) {
            $user->update($validated);

            $changeDescriptions = [];

            foreach ($changes as $field => $change) {
                $fieldLabel = ucfirst(str_replace('_', ' ', $field));

                $oldValue = $change['old'] ?? 'Not provided';
                $newValue = $change['new'] ?? 'Not provided';

                $changeDescriptions[] = $fieldLabel
                    . ': "' . $oldValue . '" → "' . $newValue . '"';
            }

            $activityLogger->log(
                'updated',
                'My Profile',
                'Updated account information: '
                    . implode('; ', $changeDescriptions),
                $user
            );
        }

        return back()->with(
            'success',
            'Your profile was updated successfully.'
        );
    }

    /**
     * Upload or replace the profile photo.
     */
    public function updatePhoto(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $user = $request->user();

        $oldPhoto = $user->profile_photo_path;

        $newPhoto = $validated['profile_photo']
            ->store('profile-photos', 'public');

        if (!$newPhoto) {
            return back()->withErrors([
                'profile_photo' => 'The profile photo could not be uploaded. Please try again.',
            ]);
        }

        $user->profile_photo_path = $newPhoto;
        $user->save();

        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $activityLogger->log(
            'updated',
            'My Profile',
            'Updated profile photo.',
            $user
        );

        return back()->with(
            'success',
            'Your profile photo was updated successfully.'
        );
    }

    /**
     * Remove the current profile photo.
     */
    public function deletePhoto(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $user = $request->user();

        if (!$user->profile_photo_path) {
            return back()->with(
                'info',
                'You do not currently have a profile photo.'
            );
        }

        Storage::disk('public')->delete($user->profile_photo_path);

        $user->profile_photo_path = null;
        $user->save();

        $activityLogger->log(
            'deleted',
            'My Profile',
            'Removed profile photo.',
            $user
        );

        return back()->with(
            'success',
            'Your profile photo was removed successfully.'
        );
    }

    /**
     * Display the Change Password page.
     */
    public function editPassword()
    {
        return view('profile.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();

        $user->password = $validated['password'];
        $user->save();

        $activityLogger->log(
            'updated',
            'My Profile',
            'Changed account password.',
            $user
        );

        return back()->with(
            'success',
            'Your password was changed successfully.'
        );
    }
}
