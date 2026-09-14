@extends('layouts.app')

@section('title', 'Firm Roster')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 border-b border-slate-200 pb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Administration</span>
            <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">User Roster</h1>
        </div>

        <div class="bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Role</th>
                        <th class="px-6 py-3 text-left">Profile</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $account)
                        <tr>
                            <td class="px-6 py-3 font-medium">{{ $account->name }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $account->email }}</td>
                            <td class="px-6 py-3">{{ $account->roleLabel() }}</td>
                            <td class="px-6 py-3 text-xs text-slate-500">
                                @if($account->isLawyer())
                                    {{ $account->lawyerProfile->specialty ?? '—' }} · {{ $account->lawyerProfile->bar_number ?? '—' }}
                                @elseif($account->isClient())
                                    {{ $account->clientProfile->company_name ?: ($account->clientProfile->phone ?? '—') }}
                                @else
                                    Principal access
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
