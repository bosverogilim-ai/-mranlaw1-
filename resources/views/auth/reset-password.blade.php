@extends('layouts.app')

@section('title', 'Set a New Password')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">Set a New Password</h2>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $email) }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input name="password" type="password" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input name="password_confirmation" type="password" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm">
                </div>
                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <label for="captcha_answer" class="block text-sm font-bold text-indigo-900 mb-2">
                        Security Verification: {{ $challenge['question'] }}
                    </label>
                    <input id="captcha_answer" name="captcha_answer" type="text" required placeholder="Your answer" class="block w-full rounded-md border border-indigo-300 p-2.5 bg-white">
                </div>
            </div>
            <button type="submit" class="w-full flex justify-center py-2.5 px-4 rounded-md shadow-sm text-sm font-medium text-white bg-indigo-700 hover:bg-indigo-800">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
