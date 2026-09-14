@extends('layouts.app')

@section('title', $lawyer->name.' | Attorney Profile')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('attorneys.index') }}" class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-slate-900">&larr; Directory</a>

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-sm shadow-sm p-8">
                <span class="text-xs font-mono text-slate-400">{{ $lawyer->lawyerProfile->bar_number }}</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">{{ $lawyer->name }}</h1>
                <p class="text-amber-600 text-xs uppercase font-bold tracking-wider mt-1">{{ $lawyer->lawyerProfile->specialty ?? 'General Counsel' }}</p>
                <p class="text-slate-600 text-sm leading-relaxed mt-6 whitespace-pre-line">{{ $lawyer->lawyerProfile->bio ?? 'Biography forthcoming.' }}</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-2">Engagement Rate</h3>
                    <p class="text-2xl font-serif font-bold">{{ $lawyer->lawyerProfile->formattedRate() }}</p>
                    <p class="text-xs text-slate-500 mt-2">{{ $lawyer->email }}</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                    <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-4">Open Consultation Windows</h3>
                    @forelse($slots as $slot)
                        <div class="mb-4 pb-4 border-b border-slate-100 last:border-0 last:mb-0 last:pb-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $slot->start_time->format('M d, Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $slot->start_time->format('g:i A') }} – {{ $slot->end_time->format('g:i A') }}</p>
                            @auth
                                @if(auth()->user()->isClient())
                                    <form action="{{ route('appointments.store') }}" method="POST" class="mt-3 space-y-2">
                                        @csrf
                                        <input type="hidden" name="consultation_slot_id" value="{{ $slot->id }}">
                                        <textarea name="notes" rows="2" placeholder="Briefing notes (optional)" class="w-full text-xs border border-slate-300 rounded-sm p-2"></textarea>
                                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold py-2 rounded-sm">Request Briefing</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-block mt-3 text-xs font-bold uppercase tracking-wider text-amber-700">Sign in as a client to book</a>
                            @endauth
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No open windows posted. Use the intake form to request a custom session.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
