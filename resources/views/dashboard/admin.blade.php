@extends('layouts.app')

@section('title', 'Executive Management Command Portal')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Firm Overview</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Administrative Center</h1>
            </div>
            <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                <a href="{{ route('admin.users') }}" class="px-5 py-2.5 border border-slate-300 hover:bg-white text-slate-700 font-medium text-sm rounded-sm transition">User Roster</a>
                <a href="{{ route('cases.create') }}" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm rounded-sm shadow transition">Open New Case File</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
            <div class="bg-white p-6 rounded-sm border border-slate-200 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Tracked Cases</p>
                <p class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $totalCases }}</p>
            </div>
            <div class="bg-white p-6 rounded-sm border border-slate-200 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Attorneys</p>
                <p class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $lawyerCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-sm border border-slate-200 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Clients</p>
                <p class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $clientCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-sm border border-slate-200 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Pending Intake</p>
                <p class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $pendingIntake }}</p>
            </div>
            <div class="bg-white p-6 rounded-sm border border-slate-200 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Open Briefings</p>
                <p class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $pendingAppointments }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white border border-slate-200 shadow-sm rounded-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-base font-serif font-bold text-slate-900">Intake Queue</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($intakeQueue as $case)
                        <a href="{{ route('cases.show', $case) }}" class="block p-5 hover:bg-slate-50">
                            <span class="text-xs font-mono text-slate-400">{{ $case->case_number }}</span>
                            <p class="font-serif font-bold text-slate-900">{{ $case->title }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $case->client->name ?? 'Unassigned guest intake' }}</p>
                        </a>
                    @empty
                        <p class="p-8 text-center text-slate-400 text-sm">No pending intake files.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-slate-200 shadow-sm rounded-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <h3 class="text-base font-serif font-bold text-slate-900">Recent Litigation Records</h3>
                    <a href="{{ route('cases.index') }}" class="text-xs font-semibold text-amber-600 uppercase">Full Index</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-100 text-slate-600 uppercase tracking-wider text-[11px] font-semibold">
                            <tr>
                                <th class="px-6 py-3">Case ID</th>
                                <th class="px-6 py-3">Matter</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($recentCases as $case)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-mono text-xs">{{ $case->case_number }}</td>
                                    <td class="px-6 py-3"><a href="{{ route('cases.show', $case) }}" class="font-medium hover:underline">{{ $case->title }}</a></td>
                                    <td class="px-6 py-3 uppercase text-xs font-bold">{{ $case->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-slate-400">No cases synchronized.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
