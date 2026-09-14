<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Prestige Law Firm')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['Cinzel', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-slate-900 font-sans min-h-screen flex flex-col justify-between">

    <nav class="bg-slate-900 text-white shadow-sm border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="font-serif font-bold text-lg tracking-widest text-amber-500 hover:text-amber-400 transition">
                        PRESTIGE LAW
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-7 text-sm font-medium">
                    <a href="{{ route('pages.about') }}" class="text-slate-300 hover:text-white transition">About</a>
                    <a href="{{ route('attorneys.index') }}" class="text-slate-300 hover:text-white transition">Attorneys</a>
                    <a href="{{ route('pages.contact') }}" class="text-slate-300 hover:text-white transition">Contact</a>
                    
                    @auth
                        <a href="{{ route('cases.index') }}" class="text-slate-300 hover:text-white transition">Cases</a>
                        <a href="{{ route('appointments.index') }}" class="text-slate-300 hover:text-white transition">Appointments</a>
                        @if(auth()->user()->isLawyer() || auth()->user()->isAdmin())
                            <a href="{{ route('slots.index') }}" class="text-slate-300 hover:text-white transition">Schedule</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="text-slate-300 hover:text-white transition">Profile</a>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-amber-500 text-slate-950 hover:bg-amber-600 transition font-semibold rounded-sm">Dashboard</a>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-red-400 transition text-xs uppercase font-bold tracking-wider">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-300 hover:text-white transition">Sign In</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 border border-amber-500/30 text-amber-400 hover:bg-amber-500 hover:text-slate-950 transition rounded-sm">Retain Counsel</a>
                    @endauth
                </div>

                <button type="button" id="mobile-nav-toggle" class="md:hidden text-slate-200 hover:text-white p-2" aria-label="Toggle menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div id="mobile-nav" class="hidden md:hidden border-t border-slate-800 px-4 pb-5 space-y-3 text-sm">
            <a href="{{ route('pages.about') }}" class="block text-slate-300">About</a>
            <a href="{{ route('attorneys.index') }}" class="block text-slate-300">Attorneys</a>
            <a href="{{ route('pages.contact') }}" class="block text-slate-300">Contact</a>
            @auth
                <a href="{{ route('cases.index') }}" class="block text-slate-300">Cases</a>
                <a href="{{ route('appointments.index') }}" class="block text-slate-300">Appointments</a>
                @if(auth()->user()->isLawyer() || auth()->user()->isAdmin())
                    <a href="{{ route('slots.index') }}" class="block text-slate-300">Schedule</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block text-slate-300">Profile</a>
                <a href="{{ route('dashboard') }}" class="block text-amber-400 font-semibold">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-red-400 text-xs uppercase font-bold tracking-wider">Sign Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-slate-300">Sign In</a>
                <a href="{{ route('register') }}" class="block text-amber-400">Retain Counsel</a>
            @endauth
        </div>
    </nav>

    <main class="flex-grow">
        @if(session('success'))
            <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-sm px-4 py-3 text-center">{{ session('success') }}</div>
        @endif
        @if(session('status'))
            <div class="bg-indigo-50 border-b border-indigo-200 text-indigo-800 text-sm px-4 py-3 text-center">{{ session('status') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border-b border-red-200 text-red-800 text-sm px-4 py-3 text-center">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-500 text-xs py-6 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <p class="font-serif text-slate-300 font-bold tracking-wider">PRESTIGE LAW CHAMBERS</p>
            </div>
            <div class="flex gap-6">
                <a href="{{ route('attorneys.index') }}" class="hover:text-slate-300 transition">Attorney Directory</a>
                <a href="{{ route('pages.privacy') }}" class="hover:text-slate-300 transition">Privacy Shield</a>
                <a href="{{ route('pages.terms') }}" class="hover:text-slate-300 transition">Terms of Engagement</a>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-nav-toggle')?.addEventListener('click', function () {
            document.getElementById('mobile-nav').classList.toggle('hidden');
        });
    </script>
</body>
</html>
