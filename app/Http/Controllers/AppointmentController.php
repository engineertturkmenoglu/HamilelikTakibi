<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pregnancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $appointments = $pregnancy->appointments()->orderBy('appointment_date')->paginate(15);

        return view('appointments.index', compact('pregnancy', 'appointments'));
    }

    public function create(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        return view('appointments.create', compact('pregnancy'));
    }

    public function store(Request $request, Pregnancy $pregnancy): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $validated = $request->validate([
            'appointment_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $pregnancy->appointments()->create([
            ...$validated,
            'appointment_date' => $validated['appointment_date'],
            'status' => 'scheduled',
        ]);

        return redirect()->route('pregnancies.appointments.index', $pregnancy)->with('success', 'Randevu eklendi.');
    }

    public function edit(Pregnancy $pregnancy, Appointment $appointment): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($appointment->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        return view('appointments.edit', compact('pregnancy', 'appointment'));
    }

    public function update(Request $request, Pregnancy $pregnancy, Appointment $appointment): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($appointment->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $validated = $request->validate([
            'appointment_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:scheduled,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update($validated);

        return redirect()->route('pregnancies.appointments.index', $pregnancy)->with('success', 'Randevu güncellendi.');
    }

    public function destroy(Pregnancy $pregnancy, Appointment $appointment): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($appointment->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $appointment->delete();

        return redirect()->route('pregnancies.appointments.index', $pregnancy)->with('success', 'Randevu silindi.');
    }
}
