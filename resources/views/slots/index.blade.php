@extends('layouts.app')

@section('title', 'Consultation Calendar')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 border-b border-slate-200 pb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Availability</span>
            <h1 class="text-3xl font-serif font-bold text-slate-900 mt-1">Consultation Schedule</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white border border-slate-200 rounded-sm shadow-sm p-6">
                <h2 class="font-serif font-bold text-slate-900 mb-4">Publish a Slot</h2>
                <form action="{{ route('slots.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @if(auth()->user()->isAdmin())
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Attorney</label>
                            <select name="lawyer_id" required class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                                <option value="">Select counsel</option>
                                @foreach($lawyers as $lawyer)
                                    <option value="{{ $lawyer->id }}">{{ $lawyer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">Start</label>
                        <input type="datetime-local" name="start_time" required class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-bold text-slate-700 mb-1">End</label>
                        <input type="datetime-local" name="end_time" required class="w-full border border-slate-300 rounded-sm p-2.5 text-sm">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 text-white text-xs uppercase tracking-wider font-bold py-3 rounded-sm">Commit Window</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-sm shadow-sm overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-100 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Window</th>
                            <th class="px-4 py-3 text-left">Counsel</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($slots as $slot)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ $slot->start_time->format('M d, Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $slot->start_time->format('g:i A') }} – {{ $slot->end_time->format('g:i A') }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $slot->lawyer->name }}</td>
                                <td class="px-4 py-3">
                                    @if($slot->is_booked)
                                        <span class="text-xs font-bold uppercase text-amber-700">Booked{{ $slot->appointment?->client ? ' · '.$slot->appointment->client->name : '' }}</span>
                                    @else
                                        <span class="text-xs font-bold uppercase text-emerald-700">Open</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @unless($slot->is_booked)
                                        <form action="{{ route('slots.destroy', $slot) }}" method="POST" onsubmit="return confirm('Remove this slot?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs uppercase font-bold text-red-600">Remove</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-400">No consultation windows posted.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
