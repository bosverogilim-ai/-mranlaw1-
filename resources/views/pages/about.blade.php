@extends('layouts.app')

@section('title', 'About Our Firm')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">
                Advocacy, Integrity, and Modern Legal Solutions
            </h1>
            <p class="mt-4 text-xl text-gray-500">
                Founded on uncompromising values, we combine decades of collective expertise with modern technology to deliver premier legal representation.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold text-xl mb-3">01. Dynamic Strategy</div>
                <p class="text-gray-600">Every legal challenge demands a bespoke approach. We meticulously analyze variables to secure decisive advantages for our clients.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold text-xl mb-3">02. Absolute Integrity</div>
                <p class="text-gray-600">Trust is our primary currency. We operate with complete transparency, maintaining rigorous ethical and professional boundaries.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold text-xl mb-3">03. Client-Centric Practice</div>
                <p class="text-gray-600">We bridge the gap between complex legal code and real-world results, ensuring our clients remain informed at every milestone.</p>
            </div>
        </div>

        <div class="bg-indigo-900 rounded-xl text-white p-8 md:p-12 shadow-md">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <div class="text-4xl font-extrabold">98%</div>
                    <div class="text-indigo-200 text-sm mt-1">Case Success Rate</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold">25+</div>
                    <div class="text-indigo-200 text-sm mt-1">Senior Attorneys</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold">10M+</div>
                    <div class="text-indigo-200 text-sm mt-1">Recovered Capital</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold">15+</div>
                    <div class="text-indigo-200 text-sm mt-1">Years in Practice</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection