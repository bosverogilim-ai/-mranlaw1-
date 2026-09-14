@extends('layouts.app')

@section('title', 'Appointments & Briefings')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Calendar</span>
                <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Appointments & Strategy Briefings</h1>
            </div>
            @if(auth()->user()->isClient())
                <a href="{{ route('attorneys.index') }}" class="mt-4 md:mt-0 px-5 py-2.5 bg-amber-500 text-slate-950 text-sm font-bold rounded-sm">Book Counsel</a>
            @elseif(!auth()->user()->isClient())
                <a href="{{ route('slots.index') }}" class="mt-4 md:mt-0 px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-sm">Manage Slots</a>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-100 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3 text-left">When</th>
                            <th class="px-6 py-3 text-left">Counsel</th>
                            <th class="px-6 py-3 text-left">Client</th>
                            <th class="px-6 py-3 text-left">Notes</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($appointments as $appointment)
                            <tr>
                                <td class="px-6 py-4">
                                    {{ $appointment->consultationSlot->start_time->format('M d, Y g:i A') }}
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $appointment->consultationSlot->lawyer->name }}</td>
                                <td class="px-6 py-4">{{ $appointment->client->name }}</td>
                                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">{{ $appointment->notes ?: '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-[11px] uppercase font-bold rounded-sm border
                                        @if($appointment->status === 'confirmed') bg-emerald-50 text-emerald-700 border-emerald-200
                                        @elseif($appointment->status === 'cancelled') bg-red-50 text-red-700 border-red-200
                                        @elseif($appointment->status === 'completed') bg-slate-100 text-slate-700 border-slate-200
                                        @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($appointment->status !== 'cancelled' && $appointment->status !== 'completed')
                                        <form action="{{ route('appointments.status.update', $appointment) }}" method="POST" class="inline-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            @if(auth()->user()->isLawyer() || auth()->user()->isAdmin())
                                                <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded-sm p-1.5">
                                                    <option value="pending" @selected($appointment->status === 'pending')>Pending</option>
                                                    <option value="confirmed" @selected($appointment->status === 'confirmed')>Confirmed</option>
                                                    <option value="completed" @selected($appointment->status === 'completed')>Completed</option>
                                                    <option value="cancelled" @selected($appointment->status === 'cancelled')>Cancelled</option>
                                                </select>
                                            @else
                                                <input type="hidden" name="status" value="cancelled">
                                                <button class="text-xs uppercase font-bold text-red-600">Cancel</button>
                                            @endif
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">No briefings on the calendar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
