@extends('layouts.app')

@section('title', 'Profile & Credentials')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Account</span>
            <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Profile & Credentials</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="bg-white border border-slate-200 rounded-sm shadow-sm p-8 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Full Name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                </div>
            </div>

            @if($user->isClient())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Phone</label>
                        <input name="phone" value="{{ old('phone', $user->clientProfile->phone ?? '') }}" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Company</label>
                        <input name="company_name" value="{{ old('company_name', $user->clientProfile->company_name ?? '') }}" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                </div>
            @endif

            @if($user->isLawyer())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Bar Number</label>
                        <input name="bar_number" value="{{ old('bar_number', $user->lawyerProfile->bar_number ?? '') }}" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Specialty</label>
                        <input name="specialty" value="{{ old('specialty', $user->lawyerProfile->specialty ?? '') }}" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Hourly Rate (USD)</label>
                    <input name="hourly_rate" type="number" min="0" value="{{ old('hourly_rate', $user->lawyerProfile?->hourlyRateInDollars()) }}" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Biography</label>
                    <textarea name="bio" rows="5" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">{{ old('bio', $user->lawyerProfile->bio ?? '') }}</textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->lawyerProfile->is_active ?? true))>
                    Visible in the public attorney directory
                </label>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">New Password</label>
                    <input name="password" type="password" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Confirm Password</label>
                    <input name="password_confirmation" type="password" class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white text-xs uppercase tracking-wider font-bold py-3 rounded-sm">Save Profile</button>
        </form>
    </div>
</div>
@endsection
