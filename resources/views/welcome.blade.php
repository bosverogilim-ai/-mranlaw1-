@extends('layouts.app')

@section('title', 'Elite Legal Advocacy & Corporate Counsel')

@section('content')
<div class="bg-white text-gray-900 font-sans antialiased">
    
    <header class="relative bg-slate-900 overflow-hidden py-24 md:py-32">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <span class="text-amber-500 uppercase tracking-widest text-xs font-bold block mb-3">Prestige & Uncompromising Integrity</span>
                <h1 class="text-4xl sm:text-6xl font-serif text-white tracking-tight leading-none mb-6">
                    Advocacy Redefined.<br><span class="text-slate-400">Results Delivered.</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-xl mb-10 leading-relaxed">
                    We provide premier corporate counsel and trial advocacy for institutional entities and discerning private clients globally.
                </p>
                <div class="flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-3.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-medium rounded-sm transition shadow-lg">Go to Command Portal</a>
                    @else
                        <a href="{{ route('register') }}" class="px-6 py-3.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-medium rounded-sm transition shadow-lg">Retain Our Firm</a>
                        <a href="{{ route('login') }}" class="px-6 py-3.5 border border-slate-700 hover:border-slate-500 text-white font-medium rounded-sm transition">Client Login</a>
                    @endauth
                    <a href="{{ route('attorneys.index') }}" class="px-6 py-3.5 border border-amber-500/40 text-amber-400 hover:bg-amber-500 hover:text-slate-950 font-medium rounded-sm transition">Browse Attorneys</a>
                </div>
            </div>
        </div>
    </header>

    <section class="border-b border-slate-100 bg-slate-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4 text-xs font-semibold tracking-wider uppercase text-slate-500">
                <div class="flex gap-6">
                    <a href="{{ route('pages.about') }}" class="hover:text-amber-600 transition">About Us</a>
                    <a href="{{ route('attorneys.index') }}" class="hover:text-amber-600 transition">Attorney Directory</a>
                    <a href="{{ route('pages.contact') }}" class="hover:text-amber-600 transition">Secure Intake Form</a>
                </div>
                <div class="flex gap-6">
                    <a href="{{ route('pages.privacy') }}" class="hover:text-amber-600 transition">Data Privacy Shield</a>
                    <a href="{{ route('pages.terms') }}" class="hover:text-amber-600 transition">Terms of Engagement</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-l-2 border-slate-900 pl-6 md:pl-12">
                <div>
                    <p class="text-3xl font-serif font-bold text-slate-900">{{ max($stats['lawyers'], 1) }}+</p>
                    <p class="text-xs uppercase tracking-wider text-slate-500 mt-1">Senior Attorneys</p>
                </div>
                <div>
                    <p class="text-3xl font-serif font-bold text-slate-900">{{ max($stats['clients'], 1) }}+</p>
                    <p class="text-xs uppercase tracking-wider text-slate-500 mt-1">Corporate Retainers</p>
                </div>
                <div>
                    <p class="text-3xl font-serif font-bold text-slate-900">{{ max($stats['cases'], 1) }}+</p>
                    <p class="text-xs uppercase tracking-wider text-slate-500 mt-1">Tracked Matters</p>
                </div>
                <div>
                    <p class="text-3xl font-serif font-bold text-slate-900">98%</p>
                    <p class="text-xs uppercase tracking-wider text-slate-500 mt-1">Verdict Success</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Expertise Within the Courtroom</span>
                    <h2 class="text-3xl font-serif font-bold text-slate-900 mt-2">Our Leading Legal Representation</h2>
                </div>
                <a href="{{ route('attorneys.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700 mt-2 md:mt-0">View full directory &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($lawyers as $lawyer)
                    <a href="{{ route('attorneys.show', $lawyer) }}" class="bg-white border border-slate-200/60 p-8 rounded-sm shadow-sm hover:shadow-md transition block">
                        <span class="text-xs font-mono uppercase text-slate-400">{{ $lawyer->lawyerProfile->bar_number ?? 'BAR-PENDING' }}</span>
                        <h3 class="text-xl font-serif font-bold text-slate-900 mt-1">{{ $lawyer->name }}</h3>
                        <p class="text-amber-600 text-xs uppercase font-bold tracking-wider mt-0.5">{{ $lawyer->lawyerProfile->specialty ?? 'General Counsel' }}</p>
                        <p class="text-slate-600 text-sm mt-4 line-clamp-3">{{ $lawyer->lawyerProfile->bio ?? 'Premier advocacy across complex commercial and trial matters.' }}</p>
                        <div class="mt-6 pt-6 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Hourly Rate</span>
                            <span class="font-bold text-slate-900">{{ $lawyer->lawyerProfile?->formattedRate() ?? 'Retainer' }}</span>
                        </div>
                    </a>
                @empty
                    <div class="md:col-span-3 bg-white border border-slate-200 p-10 text-center text-slate-400">
                        Attorney profiles will appear here once the firm roster is published.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Client Portfolio Realization</span>
                <h2 class="text-3xl font-serif font-bold text-slate-900 mt-2">Trusted by Leading Enterprises</h2>
                <p class="text-sm text-slate-500 mt-3">We securely coordinate active trial actions and governance matters for global firms across complex environments.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-slate-50 p-6 rounded-sm text-center border border-slate-100">
                    <p class="font-serif font-bold text-slate-800 text-lg">Apex Logistics Corp</p>
                    <span class="text-[10px] uppercase font-mono tracking-widest text-slate-400 block mt-1">Client Domain: Supply Chain</span>
                </div>
                <div class="bg-slate-50 p-6 rounded-sm text-center border border-slate-100">
                    <p class="font-serif font-bold text-slate-800 text-lg">Vanguard Biotechs</p>
                    <span class="text-[10px] uppercase font-mono tracking-widest text-slate-400 block mt-1">Client Domain: Health-Tech</span>
                </div>
                <div class="bg-slate-50 p-6 rounded-sm text-center border border-slate-100">
                    <p class="font-serif font-bold text-slate-800 text-lg">Omni Retail Systems</p>
                    <span class="text-[10px] uppercase font-mono tracking-widest text-slate-400 block mt-1">Client Domain: Global E-Com</span>
                </div>
                <div class="bg-slate-50 p-6 rounded-sm text-center border border-slate-100">
                    <p class="font-serif font-bold text-slate-800 text-lg">Horizon Ventures</p>
                    <span class="text-[10px] uppercase font-mono tracking-widest text-slate-400 block mt-1">Client Domain: Capital Equity</span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
