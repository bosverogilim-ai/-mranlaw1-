@extends('layouts.app')

@section('title', 'Case File Dossier Map')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('cases.index') }}" class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-slate-900 transition">&larr; Return to Index</a>
            
            <span class="px-3 py-1 text-xs font-mono font-bold bg-slate-200 text-slate-800 rounded-sm">
                ID: {{ $legalCase->case_number }}
            </span>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-8">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-600 block mb-1">Active Record Dossier</span>
                    <h1 class="text-3xl font-serif font-bold text-slate-900 mb-6">{{ $legalCase->title }}</h1>
                    
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-2 border-b border-slate-100 pb-2">Case Discovery Brief</h3>
                    <div class="text-slate-700 text-sm leading-relaxed space-y-4 whitespace-pre-line">
                        {{ $legalCase->description ?? 'No discovery notes appended to this matter block.' }}
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-8">
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-4">Evidence Vault</h3>
                    <form action="{{ route('cases.documents.store', $legalCase) }}" method="POST" enctype="multipart/form-data" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-3">
                        @csrf
                        <input type="text" name="name" placeholder="Exhibit label (optional)" class="border border-slate-300 rounded-sm p-2 text-sm">
                        <input type="file" name="document" required class="text-sm">
                        <button class="bg-slate-900 text-white text-xs uppercase font-bold rounded-sm py-2">Upload</button>
                    </form>
                    <div class="divide-y divide-slate-100">
                        @forelse($legalCase->documents as $document)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold">{{ $document->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $document->formattedSize() }} · {{ $document->uploader->name ?? 'System' }} · {{ $document->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('cases.documents.download', [$legalCase, $document]) }}" class="text-xs font-bold uppercase text-indigo-600">Download</a>
                                    <form action="{{ route('cases.documents.destroy', [$legalCase, $document]) }}" method="POST" onsubmit="return confirm('Remove this exhibit?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs font-bold uppercase text-red-600">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">No exhibits filed.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-8">
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-4">Docket Notes</h3>
                    <form action="{{ route('cases.notes.store', $legalCase) }}" method="POST" class="mb-6 space-y-3">
                        @csrf
                        <textarea name="body" rows="3" required placeholder="Add a privileged docket note..." class="w-full border border-slate-300 rounded-sm p-2.5 text-sm"></textarea>
                        <button class="px-4 py-2 bg-slate-900 text-white text-xs uppercase font-bold rounded-sm">Append Note</button>
                    </form>
                    <div class="space-y-4">
                        @forelse($legalCase->notes as $note)
                            <div class="border-l-2 border-amber-500 pl-4">
                                <p class="text-[11px] uppercase tracking-wider text-slate-400">{{ $note->user->name }} · {{ $note->created_at->format('M d, Y g:i A') }}</p>
                                <p class="text-sm text-slate-700 mt-1 whitespace-pre-line">{{ $note->body }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">No docket notes yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-3">Litigation State</h3>
                    
                    <div class="mb-4">
                        <span class="inline-block px-3 py-1 text-xs uppercase font-bold tracking-wider rounded-sm
                            @if($legalCase->status === 'open') bg-blue-50 text-blue-700 border border-blue-200
                            @elseif($legalCase->status === 'pending') bg-amber-50 text-amber-800 border border-amber-200
                            @elseif($legalCase->status === 'won') bg-emerald-50 text-emerald-700 border border-emerald-200
                            @else bg-slate-100 text-slate-700 @endif">
                            Current: {{ $legalCase->status }}
                        </span>
                    </div>

                    @if(!auth()->user()->isClient())
                        <form action="{{ route('cases.status.update', $legalCase) }}" method="POST" class="border-t border-slate-100 pt-4">
                            @csrf
                            @method('PATCH')
                            <label for="status" class="block text-xs font-semibold text-slate-500 mb-2">Alter Case Parameters</label>
                            <div class="flex gap-2">
                                <select name="status" id="status" class="w-full text-xs rounded-sm border border-slate-300 p-2 font-medium shadow-sm bg-white">
                                    @foreach(['pending','open','won','lost','settled','closed'] as $status)
                                        <option value="{{ $status }}" @selected($legalCase->status == $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-2 bg-slate-900 text-white text-xs font-bold rounded-sm hover:bg-slate-800 transition">Update</button>
                            </div>
                        </form>
                    @endif
                </div>

                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6 space-y-4">
                    <div>
                        <h4 class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Retained Counsel</h4>
                        <p class="text-sm font-semibold text-slate-900 mt-1">{{ $legalCase->lawyer->name ?? 'Unassigned' }}</p>
                        <p class="text-xs text-slate-400">{{ $legalCase->lawyer->lawyerProfile->specialty ?? 'General Litigation' }}</p>
                    </div>
                    
                    <div class="border-t border-slate-100 pt-3">
                        <h4 class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Assigned Client Entity</h4>
                        <p class="text-sm font-semibold text-slate-900 mt-1">{{ $legalCase->client->name ?? 'Unassigned intake' }}</p>
                        @if($legalCase->client->clientProfile->company_name ?? false)
                            <p class="text-xs text-slate-500 font-medium">{{ $legalCase->client->clientProfile->company_name }}</p>
                        @endif
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                        <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-3">Reassign Matter</h3>
                        <form action="{{ route('cases.assign', $legalCase) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <select name="lawyer_id" required class="w-full text-xs border border-slate-300 rounded-sm p-2">
                                @foreach($lawyers as $lawyer)
                                    <option value="{{ $lawyer->id }}" @selected($legalCase->lawyer_id == $lawyer->id)>{{ $lawyer->name }}</option>
                                @endforeach
                            </select>
                            <select name="client_id" class="w-full text-xs border border-slate-300 rounded-sm p-2">
                                <option value="">Keep / unassigned</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" @selected($legalCase->client_id == $client->id)>{{ $client->name }}</option>
                                @endforeach
                            </select>
                            <select name="status" class="w-full text-xs border border-slate-300 rounded-sm p-2">
                                @foreach(['pending','open','won','lost','settled','closed'] as $status)
                                    <option value="{{ $status }}" @selected($legalCase->status == $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="w-full bg-slate-900 text-white text-xs uppercase font-bold py-2 rounded-sm">Save Assignment</button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
