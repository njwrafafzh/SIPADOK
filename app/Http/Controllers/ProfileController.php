<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $apiToken = $request->session()->get('campus_api_token');
        $apiUrl = rtrim((string) config('services.campus_api.url'), '/');

        // Populate the new field for existing campus sessions after migration.
        if ($user->campus_id && (blank($user->program_studi) || blank($user->faculty))
            && is_string($apiToken) && $apiToken !== '' && $apiUrl !== '') {
            try {
                $response = Http::withToken($apiToken)
                    ->acceptJson()
                    ->timeout(8)
                    ->get($apiUrl . '/api/v2/profil');

                $program = data_get($response->json(), 'data.program_studi_nama')
                    ?? data_get($response->json(), 'data.program_studi');
                $faculty = \App\Models\User::normalizeFaculty(data_get($response->json(), 'data', []));

                if ($response->successful()
                    && data_get($response->json(), 'status') === true) {
                    if (blank($user->program_studi) && is_string($program) && trim($program) !== '') {
                        $user->program_studi = trim($program);
                    }
                    if (blank($user->faculty) && $faculty !== null && $user->role !== 'admin_fakultas') {
                        $user->faculty = $faculty;
                    }
                    $user->save();
                }
            } catch (Throwable $e) {
                // The profile page remains available if the campus API is offline.
            }
        }

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
