<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function show()
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);

        session(['captcha_solution' => $num1 + $num2]);

        $challengeQuestion = "What is {$num1} + {$num2}?";

        return view('pages.contact', compact('challengeQuestion'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'message' => 'required|string|min:10|max:5000',
            'captcha_answer' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    $expected = session('captcha_solution');
                    if (is_null($expected) || (int) $value !== (int) $expected) {
                        $fail('The security verification math solution is incorrect. Please attempt again.');
                    }
                },
            ],
        ]);

        session()->forget('captcha_solution');

        $user = auth()->user();

        if ($user && $user->isClient()) {
            $user->clientProfile()->updateOrCreate(
                ['user_id' => $user->id],
                ['phone' => $validated['phone']]
            );
        }

        $fallbackLawyer = User::whereIn('role', [1, 2])->orderBy('role')->first();

        if (! $fallbackLawyer) {
            return back()->withErrors([
                'message' => 'Intake cannot be filed until the firm roster is initialized.',
            ])->withInput();
        }

        LegalCase::create([
            'case_number' => 'INTAKE-'.date('Ymd').'-'.strtoupper(Str::random(4)),
            'title' => 'Intake Application: '.Str::words($validated['message'], 4, '...'),
            'description' => "--- SUBMITTED BY INTAKE FORM ---\n".
                "Client Name: {$validated['name']}\n".
                "Contact Email: {$validated['email']}\n".
                "Contact Phone: {$validated['phone']}\n\n".
                "--- INTENDED LEGAL MATTERS BRIEF ---\n".
                $validated['message'],
            'status' => 'pending',
            'client_id' => $user?->id,
            'lawyer_id' => $fallbackLawyer->isLawyer() ? $fallbackLawyer->id : (User::where('role', 2)->value('id') ?? $fallbackLawyer->id),
        ]);

        return back()->with(
            'success',
            'Your secure legal matter file has been initiated directly into our registry systems as "Pending Review". Our corporate attorneys will assess the variables shortly.'
        );
    }
}
