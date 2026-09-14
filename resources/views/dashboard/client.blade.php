@extends('layouts.app')

@section('title', 'Secure Retained Client Portal')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Client Command Workspace</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Corporate Client Portal</h1>
            </div>
            <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                <a href="{{ route('attorneys.index') }}" class="px-5 py-2.5 border border-slate-300 text-slate-800 font-bold text-sm rounded-sm">Browse Attorneys</a>
                <a href="{{ route('pages.contact') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm rounded-sm transition shadow">Request Review</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-base font-serif font-bold text-slate-900">Your Retained Cases & Active Litigation</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($cases as $case)
                        <div class="p-6 hover:bg-slate-50 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-mono text-slate-400 block">{{ $case->case_number }}</span>
                                <h4 class="font-serif font-bold text-slate-900 text-lg mt-0.5"><a href="{{ route('cases.show', $case) }}" class="hover:underline">{{ $case->title }}</a></h4>
                                <p class="text-xs text-slate-500 mt-1">Lead Counsel: <strong>{{ $case->lawyer->name }}</strong></p>
                            </div>
                            <div>
                                <span class="px-3 py-1 text-xs uppercase font-bold tracking-wider rounded-sm
                                    {{ $case->status === 'open' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-700' }}">
                                    Status: {{ $case->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400">No records found. Book counsel or submit an intake file to open a matter.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                <h3 class="text-base font-serif font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Your Briefing Schedule</h3>
                <div class="space-y-4">
                    @forelse($appointments as $appt)
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-sm">
                            <span class="text-[10px] font-mono font-bold uppercase text-indigo-600 block">
                                {{ $appt->consultationSlot->start_time->format('F d, Y h:i A') }}
                            </span>
                            <p class="text-sm font-semibold text-slate-900 mt-1">Review with counsel: {{ $appt->consultationSlot->lawyer->name }}</p>
                            <span class="inline-block mt-2 text-[10px] uppercase font-bold px-2 py-0.5 bg-slate-200 text-slate-700 rounded-sm">{{ $appt->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No scheduled briefs. Browse the attorney directory to lock a consultation window.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
