@extends('layouts.app')

@section('title', 'Master Litigation Registry')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Firm Records</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Litigation Index Registry</h1>
            </div>
            @if(!auth()->user()->isClient())
                <a href="{{ route('cases.create') }}" class="mt-4 md:mt-0 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm rounded-sm shadow transition">
                    Open New Legal Case File
                </a>
            @endif
        </div>

        <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title, case number, or brief" class="rounded-sm border border-slate-300 p-2.5 text-sm">
            <select name="status" class="rounded-sm border border-slate-300 p-2.5 text-sm bg-white">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="bg-slate-900 text-white text-sm font-semibold rounded-sm px-4 py-2.5">Filter Registry</button>
        </form>

        <div class="bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600 uppercase tracking-wider text-[11px] font-semibold">
                        <tr>
                            <th class="px-6 py-4">Case Registry ID</th>
                            <th class="px-6 py-4">Legal Matter Title</th>
                            <th class="px-6 py-4">Lead Attorney</th>
                            <th class="px-6 py-4">Retained Client</th>
                            <th class="px-6 py-4">Current Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        @forelse($cases as $case)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 font-mono text-xs text-slate-500 font-semibold">{{ $case->case_number }}</td>
                                <td class="px-6 py-4 font-serif font-bold text-slate-900 text-base">
                                    <a href="{{ route('cases.show', $case) }}" class="hover:text-amber-600 transition">{{ $case->title }}</a>
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $case->lawyer->name ?? 'Unassigned' }}</td>
                                <td class="px-6 py-4 font-medium">{{ $case->client->name ?? 'Unassigned intake' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-[11px] uppercase font-bold rounded-sm tracking-wider border
                                        @if($case->status === 'open') bg-blue-50 text-blue-700 border-blue-200
                                        @elseif($case->status === 'pending') bg-amber-50 text-amber-800 border-amber-200
                                        @elseif($case->status === 'won') bg-emerald-50 text-emerald-700 border-emerald-200
                                        @elseif($case->status === 'lost') bg-red-50 text-red-700 border-red-200
                                        @else bg-slate-50 text-slate-600 border-slate-200 @endif">
                                        {{ $case->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('cases.show', $case) }}" class="text-xs font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-900">View Dossier &rarr;</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    No active litigation files map to this authentication scope.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
