<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class LawyerDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $specialties = User::query()
            ->where('role', 2)
            ->whereHas('lawyerProfile', fn ($query) => $query->where('is_active', true)->whereNotNull('specialty'))
            ->with('lawyerProfile')
            ->get()
            ->pluck('lawyerProfile.specialty')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $lawyers = User::query()
            ->where('role', 2)
            ->whereHas('lawyerProfile', function ($query) use ($request) {
                $query->where('is_active', true);

                if ($request->filled('specialty')) {
                    $query->where('specialty', $request->string('specialty'));
                }
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhereHas('lawyerProfile', fn ($profile) => $profile
                            ->where('specialty', 'like', "%{$term}%")
                            ->orWhere('bio', 'like', "%{$term}%")
                            ->orWhere('bar_number', 'like', "%{$term}%"));
                });
            })
            ->with('lawyerProfile')
            ->orderBy('name')
            ->get();

        return view('attorneys.index', compact('lawyers', 'specialties'));
    }

    public function show(User $user)
    {
        abort_unless($user->isLawyer() && $user->lawyerProfile?->is_active, 404);

        $user->load('lawyerProfile');

        $slots = $user->consultationSlots()
            ->where('is_booked', false)
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->get();

        return view('attorneys.show', [
            'lawyer' => $user,
            'slots' => $slots,
        ]);
    }
}
