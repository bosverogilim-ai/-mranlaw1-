<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $lawyers = User::query()
            ->where('role', 2)
            ->whereHas('lawyerProfile', fn ($query) => $query->where('is_active', true))
            ->with('lawyerProfile')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'lawyers' => User::where('role', 2)->count(),
            'clients' => User::where('role', 3)->count(),
            'cases' => LegalCase::count(),
        ];

        return view('welcome', compact('lawyers', 'stats'));
    }
}
