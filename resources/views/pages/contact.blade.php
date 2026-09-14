@extends('layouts.app')

@section('title', 'Contact Legal Representation')

@section('content')
<div class="py-12 bg-white font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600 block mb-2">Secure Intake Channel</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 sm:text-4xl">Schedule a Consultation</h1>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Reach out to our administrative team to book an evaluation or to route urgent corporate case files to specialized legal counsel.
                </p>

                <div class="mt-8 space-y-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 text-slate-900 mt-1">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-serif font-bold text-slate-900 uppercase tracking-wider">Corporate HQ</h3>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">742 Corporate Legal Avenue, Suite 100<br>New York, NY 10001</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="flex-shrink-0 text-slate-900 mt-1">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-serif font-bold text-slate-900 uppercase tracking-wider">Direct Contact</h3>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">Phone: +1 (555) 901-2345<br>Email: intake@lawfirm.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 p-8 rounded-sm border border-slate-200/60 shadow-sm">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 text-sm font-medium rounded-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-sm font-medium">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pages.contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Full Name</label>
                        <input type="text" name="name" id="name" required 
                            value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}" 
                            class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email Address</label>
                            <input type="email" name="email" id="email" required 
                                value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" 
                                class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white text-sm">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Phone Number</label>
                            <input type="text" name="phone" id="phone" required 
                                value="{{ old('phone', (auth()->check() && auth()->user()->clientProfile) ? auth()->user()->clientProfile->phone : '') }}" 
                                placeholder="Include country code"
                                class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Brief Overview of Legal Matter</label>
                        <textarea id="message" name="message" rows="4" required 
                            placeholder="Provide operational context regarding your dispute or asset structure application..."
                            class="w-full rounded-sm border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 border bg-white text-sm">{{ old('message') }}</textarea>
                    </div>

                    <div class="p-4 bg-amber-50/60 rounded-sm border border-amber-200/70">
                        <label for="captcha_answer" class="block text-xs font-bold uppercase tracking-wider text-amber-900 mb-2">
                            Security Verification: {{ $challengeQuestion }}
                        </label>
                        <input id="captcha_answer" name="captcha_answer" type="text" required placeholder="Provide answer value" 
                            class="block w-full rounded-sm border-amber-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 p-2.5 text-sm bg-white">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-slate-900 text-white font-medium py-3 rounded-sm hover:bg-slate-800 transition tracking-wider uppercase text-xs shadow shadow-slate-900/10">
                            Submit Secure Intake File
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection