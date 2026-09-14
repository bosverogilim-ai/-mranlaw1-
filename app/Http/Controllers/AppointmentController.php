<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ConsultationSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $appointments = Appointment::query()
            ->with(['client', 'consultationSlot.lawyer.lawyerProfile'])
            ->when($user->isLawyer(), function ($query) use ($user) {
                $query->whereHas('consultationSlot', fn ($slot) => $slot->where('lawyer_id', $user->id));
            })
            ->when($user->isClient(), fn ($query) => $query->where('client_id', $user->id))
            ->latest()
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isClient(), 403, 'Only retained clients can book consultation slots.');

        $validated = $request->validate([
            'consultation_slot_id' => ['required', 'exists:consultation_slots,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment = DB::transaction(function () use ($validated, $user) {
            $slot = ConsultationSlot::lockForUpdate()->findOrFail($validated['consultation_slot_id']);

            if ($slot->is_booked || $slot->start_time->isPast()) {
                abort(422, 'That consultation window is no longer available.');
            }

            $slot->update(['is_booked' => true]);

            return Appointment::create([
                'consultation_slot_id' => $slot->id,
                'client_id' => $user->id,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Consultation request submitted. Counsel will confirm the briefing shortly.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = Auth::user();
        $slot = $appointment->consultationSlot;

        $isOwnerLawyer = $user->isLawyer() && $slot->lawyer_id === $user->id;
        $isOwnerClient = $user->isClient() && $appointment->client_id === $user->id;

        abort_unless($user->isAdmin() || $isOwnerLawyer || $isOwnerClient, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
        ]);

        if ($user->isClient() && ! in_array($validated['status'], ['cancelled'], true)) {
            abort(403, 'Clients may only cancel their own briefings.');
        }

        $appointment->update(['status' => $validated['status']]);

        if ($validated['status'] === 'cancelled') {
            $slot->update(['is_booked' => false]);
        }

        return back()->with('success', 'Appointment status updated.');
    }
}
