@extends('layouts.app')

@section('title', 'Attorney Litigation Command Suite')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between border-b border-slate-200 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Active Counsel Docket</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Welcome back, Counselor.</h1>
            </div>
            <div class="mt-4 md:mt-0 flex gap-3">
                <a href="{{ route('slots.index') }}" class="px-4 py-2 border border-slate-300 text-sm font-semibold rounded-sm">Manage Schedule</a>
                <a href="{{ route('cases.create') }}" class="px-4 py-2 bg-slate-900 text-white text-sm font-semibold rounded-sm">Open Case</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                        <h3 class="text-base font-serif font-bold text-slate-900">Your Active Case Docket</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($cases as $case)
                            <div class="p-6 hover:bg-slate-50 transition flex justify-between items-start gap-4">
                                <div>
                                    <span class="text-xs font-mono text-slate-400 block">{{ $case->case_number }}</span>
                                    <h4 class="font-serif font-bold text-slate-900 text-lg mt-0.5"><a href="{{ route('cases.show', $case) }}" class="hover:underline">{{ $case->title }}</a></h4>
                                    <p class="text-xs text-slate-500 mt-1">Client: <strong>{{ $case->client->name ?? 'Unassigned intake' }}</strong></p>
                                </div>
                                <form action="{{ route('cases.status.update', $case) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-xs rounded-sm border border-slate-300 p-1.5 font-medium shadow-sm bg-white">
                                        @foreach(['pending','open','won','lost','settled','closed'] as $status)
                                            <option value="{{ $status }}" @selected($case->status == $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        @empty
                            <div class="p-6 text-center text-slate-400">No active cases assigned to your bar number profile.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Open consultation windows</p>
                    <p class="text-3xl font-serif font-bold mt-1">{{ $openSlots }}</p>
                    <a href="{{ route('slots.index') }}" class="text-xs font-bold uppercase tracking-wider text-amber-700 mt-3 inline-block">Publish availability</a>
                </div>
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                    <h3 class="text-base font-serif font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Upcoming Strategy Briefings</h3>
                    <div class="space-y-4">
                        @forelse($appointments as $appt)
                            <div class="p-4 bg-slate-50 rounded-sm border border-slate-100">
                                <span class="text-[10px] uppercase tracking-wider font-bold text-indigo-600 block">
                                    {{ $appt->consultationSlot->start_time->format('M d, Y @ h:i A') }}
                                </span>
                                <p class="text-sm font-semibold text-slate-900 mt-1">Briefing with {{ $appt->client->name }}</p>
                                <span class="inline-block mt-2 text-[10px] uppercase tracking-wide px-2 py-0.5 rounded-sm font-bold bg-amber-100 text-amber-800">{{ $appt->status }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400 text-center py-6">No modern briefing appointments locked into the calendar layout.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
