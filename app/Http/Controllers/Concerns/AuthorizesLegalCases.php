<?php

namespace App\Http\Controllers\Concerns;

use App\Models\LegalCase;
use Illuminate\Support\Facades\Auth;

trait AuthorizesLegalCases
{
    protected function authorizeCaseAccess(LegalCase $legalCase): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isLawyer() && $legalCase->lawyer_id === $user->id) {
            return;
        }

        if ($user->isClient() && $legalCase->client_id === $user->id) {
            return;
        }

        abort(403, 'You do not have access to this case file.');
    }
}
