<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['lawyerProfile', 'clientProfile']);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'hourly_rate' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'bar_number' => ['nullable', 'string', 'max:100', Rule::unique('lawyer_profiles', 'bar_number')->ignore($user->lawyerProfile?->id)],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (filled($validated['password'] ?? null)) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if ($user->isClient()) {
            $user->clientProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $validated['phone'] ?? null,
                    'company_name' => $validated['company_name'] ?? null,
                ]
            );
        }

        if ($user->isLawyer()) {
            $user->lawyerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bar_number' => $validated['bar_number'] ?? $user->lawyerProfile?->bar_number,
                    'specialty' => $validated['specialty'] ?? null,
                    'bio' => $validated['bio'] ?? null,
                    'hourly_rate' => isset($validated['hourly_rate']) ? ((int) $validated['hourly_rate'] * 100) : ($user->lawyerProfile?->hourly_rate ?? 0),
                    'is_active' => $request->boolean('is_active'),
                ]
            );
        }

        return back()->with('success', 'Profile records updated.');
    }
}
