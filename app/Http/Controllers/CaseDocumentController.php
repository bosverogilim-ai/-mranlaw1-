<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesLegalCases;
use App\Models\CaseDocument;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CaseDocumentController extends Controller
{
    use AuthorizesLegalCases;

    public function store(Request $request, LegalCase $legalCase)
    {
        $this->authorizeCaseAccess($legalCase);

        $validated = $request->validate([
            'document' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,png,jpg,jpeg,txt,zip'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $validated['document'];
        $path = $file->store('case-documents/'.$legalCase->id);

        $legalCase->documents()->create([
            'name' => $validated['name'] ?: $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Document secured in the case vault.');
    }

    public function download(LegalCase $legalCase, CaseDocument $document)
    {
        $this->authorizeCaseAccess($legalCase);
        abort_unless($document->legal_case_id === $legalCase->id, 404);

        return Storage::download($document->file_path, $document->name);
    }

    public function destroy(LegalCase $legalCase, CaseDocument $document)
    {
        $this->authorizeCaseAccess($legalCase);
        abort_unless($document->legal_case_id === $legalCase->id, 404);

        $user = Auth::user();
        abort_unless($user->isAdmin() || $user->isLawyer() || $document->uploaded_by === $user->id, 403);

        Storage::delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document removed from the case vault.');
    }
}
