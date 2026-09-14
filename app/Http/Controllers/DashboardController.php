<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'totalCases' => LegalCase::count(),
                'lawyerCount' => User::where('role', 2)->count(),
                'clientCount' => User::where('role', 3)->count(),
                'pendingIntake' => LegalCase::where('status', 'pending')->count(),
                'pendingAppointments' => Appointment::where('status', 'pending')->count(),
                'recentCases' => LegalCase::with(['lawyer', 'client'])->latest()->take(5)->get(),
                'intakeQueue' => LegalCase::with(['lawyer', 'client'])->where('status', 'pending')->latest()->take(5)->get(),
            ]);
        }

        if ($user->isLawyer()) {
            return view('dashboard.lawyer', [
                'cases' => $user->legalCasesAsLawyer()->with('client')->latest()->get(),
                'appointments' => Appointment::whereHas('consultationSlot', function ($query) use ($user) {
                    $query->where('lawyer_id', $user->id);
                })->with(['client', 'consultationSlot'])->latest()->take(8)->get(),
                'openSlots' => $user->consultationSlots()->where('is_booked', false)->where('start_time', '>', now())->count(),
            ]);
        }

        return view('dashboard.client', [
            'cases' => $user->legalCasesAsClient()->with('lawyer')->latest()->get(),
            'appointments' => $user->appointments()->with('consultationSlot.lawyer')->latest()->take(8)->get(),
        ]);
    }
}
