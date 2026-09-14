<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesLegalCases;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseNoteController extends Controller
{
    use AuthorizesLegalCases;

    public function store(Request $request, LegalCase $legalCase)
    {
        $this->authorizeCaseAccess($legalCase);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $legalCase->notes()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Note appended to the case docket.');
    }
}
