<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SlotController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_unless($user->isLawyer() || $user->isAdmin(), 403);

        $slots = ConsultationSlot::query()
            ->when($user->isLawyer(), fn ($query) => $query->where('lawyer_id', $user->id))
            ->with(['lawyer', 'appointment.client'])
            ->orderBy('start_time')
            ->get();

        $lawyers = $user->isAdmin()
            ? User::where('role', 2)->with('lawyerProfile')->orderBy('name')->get()
            : collect();

        return view('slots.index', compact('slots', 'lawyers'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->isLawyer() || $user->isAdmin(), 403);

        $validated = $request->validate([
            'lawyer_id' => ['nullable', 'exists:users,id'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time' => ['required', 'date', 'after:start_time'],
        ]);

        $lawyerId = $user->isAdmin()
            ? ($validated['lawyer_id'] ?? null)
            : $user->id;

        if (! $lawyerId) {
            return back()->withErrors(['lawyer_id' => 'Select an attorney for this slot.']);
        }

        $lawyer = User::findOrFail($lawyerId);
        abort_unless($lawyer->isLawyer(), 422);

        $overlap = ConsultationSlot::query()
            ->where('lawyer_id', $lawyerId)
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return back()->withErrors(['start_time' => 'This window overlaps an existing consultation slot.'])->withInput();
        }

        ConsultationSlot::create([
            'lawyer_id' => $lawyerId,
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return back()->with('success', 'Consultation slot published to the booking calendar.');
    }

    public function destroy(ConsultationSlot $slot)
    {
        $user = Auth::user();

        abort_unless($user->isAdmin() || ($user->isLawyer() && $slot->lawyer_id === $user->id), 403);
        abort_if($slot->is_booked, 422, 'Booked slots cannot be removed. Cancel the appointment first.');

        $slot->delete();

        return back()->with('success', 'Consultation slot removed.');
    }
}
