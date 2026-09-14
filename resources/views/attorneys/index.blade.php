@extends('layouts.app')

@section('title', 'Attorney Directory')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 border-b border-slate-200 pb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Firm Roster</span>
            <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Attorney Directory</h1>
            <p class="text-sm text-slate-500 mt-2 max-w-2xl">Search active counsel by name or practice area and book an available consultation window.</p>
        </div>

        <form method="GET" action="{{ route('attorneys.index') }}" class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, specialty, or bar number" class="rounded-sm border border-slate-300 p-2.5 text-sm">
            <select name="specialty" class="rounded-sm border border-slate-300 p-2.5 text-sm bg-white">
                <option value="">All practice areas</option>
                @foreach($specialties as $specialty)
                    <option value="{{ $specialty }}" @selected(request('specialty') === $specialty)>{{ $specialty }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-slate-900 text-white text-sm font-semibold rounded-sm px-4 py-2.5 hover:bg-slate-800">Filter Roster</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($lawyers as $lawyer)
                <a href="{{ route('attorneys.show', $lawyer) }}" class="bg-white border border-slate-200 p-6 rounded-sm shadow-sm hover:shadow-md transition">
                    <span class="text-xs font-mono text-slate-400">{{ $lawyer->lawyerProfile->bar_number }}</span>
                    <h2 class="text-xl font-serif font-bold text-slate-900 mt-1">{{ $lawyer->name }}</h2>
                    <p class="text-amber-600 text-xs uppercase font-bold tracking-wider mt-1">{{ $lawyer->lawyerProfile->specialty ?? 'General Counsel' }}</p>
                    <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ $lawyer->lawyerProfile->bio }}</p>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Hourly rate</span>
                        <span class="font-bold">{{ $lawyer->lawyerProfile->formattedRate() }}</span>
                    </div>
                </a>
            @empty
                <div class="md:col-span-3 bg-white border border-slate-200 p-10 text-center text-slate-400">
                    No attorneys match the current filter.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
