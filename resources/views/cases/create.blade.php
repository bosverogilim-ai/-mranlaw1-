@extends('layouts.app')

@section('title', 'Initiate Legal Matter File')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6">
            <a href="{{ route('cases.index') }}" class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-slate-900 transition">&larr; Back to Registry Index</a>
        </div>

        <div class="bg-white border border-slate-200 shadow-sm rounded-sm p-8 md:p-10">
            <div class="border-b border-slate-100 pb-5 mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Intake Processing</span>
                <h1 class="text-2xl font-serif font-bold text-slate-900 mt-1">Open Corporate Legal Matter File</h1>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-sm">
                    <p class="font-bold mb-1">Please correct the initialization errors below:</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cases.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="case_number" class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-2">Unique Case Number ID</label>
                        <input type="text" name="case_number" id="case_number" required value="{{ old('case_number', 'CASE-'.date('Y').'-'.rand(1000,9999)) }}" class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-slate-50 font-mono text-sm">
                    </div>

                    <div>
                        <label for="title" class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-2">Matter Title / Alignment</label>
                        <input type="text" name="title" id="title" required placeholder="e.g., Venture Capital Restructuring" value="{{ old('title') }}" class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="lawyer_id" class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-2">Assign Lead Counsel</label>
                        <select name="lawyer_id" id="lawyer_id" required class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white">
                            <option value="">-- Select Bar Attorney --</option>
                            @foreach($lawyers as $lawyer)
                                <option value="{{ $lawyer->id }}" {{ old('lawyer_id') == $lawyer->id ? 'selected' : '' }}>{{ $lawyer->name }} ({{ $lawyer->lawyerProfile->specialty ?? 'General Counsel' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="client_id" class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-2">Retained Client Entity</label>
                        <select name="client_id" id="client_id" required class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white">
                            <option value="">-- Select Corporate Client --</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }} {{ $client->clientProfile->company_name ? '- '.$client->clientProfile->company_name : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-2">Case Discovery Overview & Context</label>
                    <textarea name="description" id="description" rows="5" placeholder="Document active variables, jurisdiction scopes, and legal targets..." class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border">{{ old('description') }}</textarea>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-slate-900 text-white font-medium py-3 rounded-sm hover:bg-slate-800 transition tracking-wider uppercase text-xs shadow-md">
                        Commit Case File to Server Ledger
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection