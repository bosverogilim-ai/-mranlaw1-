@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 bg-white p-8 md:p-12 rounded-xl shadow-sm border border-gray-200">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Terms and Conditions</h1>
        <p class="text-sm text-gray-400 mb-8">Effective Date: June 13, 2026</p>

        <div class="prose prose-indigo max-w-none text-gray-600 space-y-6">
            <p>
                Welcome to our online platform. By utilizing this framework, logging into secure portals, or initiating retainer/consultation requests, you explicitly agree to align with the terms specified herein.
            </p>

            <h2 class="text-xl font-bold text-gray-900 mt-6">1. No Attorney-Client Relationship Formed</h2>
            <p>
                Utilizing this web interface, filling out digital contact arrays, or submitting standard intake forms does <strong>not</strong> constitute an official attorney-client relationship. An active, legally binding relationship is established exclusively when a custom, explicit Retainer Agreement is executed by authorized attorneys representing our firm.
            </p>

            <h2 class="text-xl font-bold text-gray-900 mt-6">2. User Account Obligations</h2>
            <p>
                Authorized clients and lawyers are fully responsible for preserving the confidentiality of their authentication states, sessions, and passwords. Any malicious attempt to exploit endpoints, manipulate parameters, or compromise platform data layers will result in immediate termination of system access.
            </p>

            <h2 class="text-xl font-bold text-gray-900 mt-6">3. Limitations of Liability</h2>
            <p>
                The information provided on this platform serves general informational goals and does not constitute formal legal counsel. We hold zero liability for unexpected service access disruptions or errors within data arrays submitted by users.
            </p>
        </div>
    </div>
</div>
@endsection