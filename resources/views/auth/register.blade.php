@extends('layouts.app')

@section('title', 'Create Firm Account')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">Create Account</h2>
        </div>
        
        @if ($errors->any())
            <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Account Type</label>
                    <select id="role" name="role" required onchange="toggleRoleFields(this.value)" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="3" {{ old('role', 3) == 3 ? 'selected' : '' }}>Client</option>
                        <option value="2" {{ old('role') == 2 ? 'selected' : '' }}>Lawyer</option>
                    </select>
                </div>

                <div id="client_fields" class="space-y-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number <span class="text-red-500">*</span></label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name <span class="text-xs text-gray-400">(Optional)</span></label>
                        <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div id="lawyer_fields" class="space-y-4 hidden">
                    <div>
                        <label for="bar_number" class="block text-sm font-medium text-gray-700">Bar Number <span class="text-red-500">*</span></label>
                        <input id="bar_number" name="bar_number" type="text" value="{{ old('bar_number') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="specialty" class="block text-sm font-medium text-gray-700">Legal Specialty <span class="text-red-500">*</span></label>
                        <input id="specialty" name="specialty" type="text" placeholder="e.g. Corporate Law" value="{{ old('specialty') }}" class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input name="password" type="password" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input name="password_confirmation" type="password" required class="mt-1 block w-full rounded-md border border-gray-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <label for="captcha_answer" class="block text-sm font-bold text-indigo-900 mb-2">
                        Security Verification: {{ $challenge['question'] }}
                    </label>
                    <input id="captcha_answer" name="captcha_answer" type="text" required placeholder="Your answer" class="block w-full rounded-md border border-indigo-300 p-2.5 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-700 hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                Complete Registration
            </button>
        </form>
    </div>
</div>

<script>
    function toggleRoleFields(roleId) {
        const clientBox = document.getElementById('client_fields');
        const lawyerBox = document.getElementById('lawyer_fields');
        
        if (parseInt(roleId) === 2) {
            // Show Lawyer Fields, Hide Client Fields
            lawyerBox.classList.remove('hidden');
            clientBox.classList.add('hidden');
        } else {
            // Show Client Fields, Hide Lawyer Fields
            clientBox.classList.remove('hidden');
            lawyerBox.classList.add('hidden');
        }
    }

    // Trigger on page load to handle old selection persistence during validation errors
    document.addEventListener("DOMContentLoaded", function() {
        const currentRole = document.getElementById('role').value;
        toggleRoleFields(currentRole);
    });
</script>
@endsection