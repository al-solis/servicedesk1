<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request, ?User $user = null): RedirectResponse
    {
        $actor = $request->user();
        $target = $user ?? $actor;          // keeps the old password.update route working
        $isSelf = $target->id === $actor->id;

        // Non-admins can only change their own password
        if (!$isSelf && !$actor->isAdmin()) {
            abort(403);
        }

        $rules = [
            'password' => ['required', 'confirmed'],
        ];

        // Current password only when changing your own password
        if ($isSelf) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $request->validateWithBag('updatePassword', $rules);

        $target->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password-updated');
    }
}
