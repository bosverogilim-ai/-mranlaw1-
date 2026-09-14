@extends('layouts.app')

@section('title', 'Portal Gateway Sign In')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">Sign In to Portal</h2>
        </div>

        @if (session('status'))
            <div class="p-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <label for="captcha_answer" class="block text-sm font-bold text-indigo-900 mb-2">
                        Security Verification: {{ $challenge['question'] }}
                    </label>
                    <input id="captcha_answer" name="captcha_answer" type="text" required placeholder="Your answer" class="block w-full rounded-md border border-indigo-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-gray-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-gray-300">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Forgot your password?</a>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-700 hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection