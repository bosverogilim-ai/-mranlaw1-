<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesLegalCases;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    use AuthorizesLegalCases;

    public function index(Request $request)
    {
        $user = Auth::user();

        $cases = match (true) {
            $user->isAdmin() => LegalCase::query(),
            $user->isLawyer() => $user->legalCasesAsLawyer(),
            default => $user->legalCasesAsClient(),
        };

        $cases = $cases
            ->with(['lawyer', 'client'])
            ->search($request->string('q')->toString())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->get();

        return view('cases.index', [
            'cases' => $cases,
            'statuses' => LegalCase::STATUSES,
        ]);
    }

    public function create()
    {
        abort_if(Auth::user()->isClient(), 403, 'Clients cannot manually initiate case files.');

        $lawyers = User::where('role', 2)->with('lawyerProfile')->orderBy('name')->get();
        $clients = User::where('role', 3)->with('clientProfile')->orderBy('name')->get();

        return view('cases.create', compact('lawyers', 'clients'));
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->isClient(), 403);

        $validated = $request->validate([
            'case_number' => ['required', 'string', 'unique:legal_cases,case_number'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_id' => ['required', 'exists:users,id'],
            'lawyer_id' => ['required', 'exists:users,id'],
        ]);

        LegalCase::create($validated);

        return redirect()->route('cases.index')->with('success', 'Legal case created successfully.');
    }

    public function show(LegalCase $legalCase)
    {
        $this->authorizeCaseAccess($legalCase);

        $legalCase->load([
            'lawyer.lawyerProfile',
            'client.clientProfile',
            'documents.uploader',
            'notes.user',
        ]);

        $lawyers = Auth::user()->isAdmin()
            ? User::where('role', 2)->orderBy('name')->get()
            : collect();
        $clients = Auth::user()->isAdmin()
            ? User::where('role', 3)->orderBy('name')->get()
            : collect();

        return view('cases.show', compact('legalCase', 'lawyers', 'clients'));
    }

    public function updateStatus(Request $request, LegalCase $legalCase)
    {
        $user = Auth::user();

        if ($user->isClient() || ($user->isLawyer() && $legalCase->lawyer_id !== $user->id)) {
            abort(403, 'Unauthorized status alteration adjustment.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', LegalCase::STATUSES)],
        ]);

        $legalCase->update(['status' => $validated['status']]);

        return back()->with('success', 'Case state updated successfully.');
    }

    public function assign(Request $request, LegalCase $legalCase)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'lawyer_id' => ['required', 'exists:users,id'],
            'client_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', 'in:'.implode(',', LegalCase::STATUSES)],
        ]);

        $legalCase->update([
            'lawyer_id' => $validated['lawyer_id'],
            'client_id' => $validated['client_id'] ?? $legalCase->client_id,
            'status' => $validated['status'] ?? $legalCase->status,
        ]);

        return back()->with('success', 'Case assignment updated.');
    }
}
