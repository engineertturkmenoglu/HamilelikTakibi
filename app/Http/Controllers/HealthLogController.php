<?php

namespace App\Http\Controllers;

use App\Models\HealthLog;
use App\Models\Pregnancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HealthLogController extends Controller
{
    public function index(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $healthLogs = $pregnancy->healthLogs()->orderByDesc('log_date')->paginate(15);

        // Grafik için son 90 günün verileri (ters kronolojik)
        $chartLogs = $pregnancy->healthLogs()
            ->where('log_date', '>=', now()->subDays(90))
            ->orderBy('log_date')
            ->get();

        $chartData = [
            'labels' => $chartLogs->map(fn ($l) => $l->log_date->translatedFormat('d M'))->values()->toArray(),
            'weight' => $chartLogs->map(fn ($l) => $l->weight)->values()->toArray(),
            'systolic' => $chartLogs->map(fn ($l) => $l->blood_pressure_systolic)->values()->toArray(),
            'diastolic' => $chartLogs->map(fn ($l) => $l->blood_pressure_diastolic)->values()->toArray(),
        ];

        return view('health-logs.index', compact('pregnancy', 'healthLogs', 'chartData'));
    }

    public function create(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        return view('health-logs.create', compact('pregnancy'));
    }

    public function store(Request $request, Pregnancy $pregnancy): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $validated = $request->validate([
            'log_date' => ['required', 'date', 'before_or_equal:today'],
            'weight' => ['nullable', 'numeric', 'min:30', 'max:200'],
            'blood_pressure_systolic' => ['nullable', 'integer', 'min:70', 'max:200'],
            'blood_pressure_diastolic' => ['nullable', 'integer', 'min:40', 'max:130'],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => ['string', 'max:100'],
            'kick_count' => ['nullable', 'integer', 'min:0', 'max:999'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $pregnancy->healthLogs()->create($validated);

        return redirect()->route('pregnancies.health-logs.index', $pregnancy)->with('success', 'Sağlık kaydı eklendi.');
    }

    public function edit(Pregnancy $pregnancy, HealthLog $healthLog): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($healthLog->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        return view('health-logs.edit', compact('pregnancy', 'healthLog'));
    }

    public function update(Request $request, Pregnancy $pregnancy, HealthLog $healthLog): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($healthLog->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $validated = $request->validate([
            'log_date' => ['required', 'date', 'before_or_equal:today'],
            'weight' => ['nullable', 'numeric', 'min:30', 'max:200'],
            'blood_pressure_systolic' => ['nullable', 'integer', 'min:70', 'max:200'],
            'blood_pressure_diastolic' => ['nullable', 'integer', 'min:40', 'max:130'],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => ['string', 'max:100'],
            'kick_count' => ['nullable', 'integer', 'min:0', 'max:999'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $healthLog->update($validated);

        return redirect()->route('pregnancies.health-logs.index', $pregnancy)->with('success', 'Sağlık kaydı güncellendi.');
    }

    public function destroy(Pregnancy $pregnancy, HealthLog $healthLog): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($healthLog->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $healthLog->delete();

        return redirect()->route('pregnancies.health-logs.index', $pregnancy)->with('success', 'Sağlık kaydı silindi.');
    }
}
