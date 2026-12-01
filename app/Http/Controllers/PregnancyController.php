<?php

namespace App\Http\Controllers;

use App\Models\Pregnancy;
use App\Models\PregnancyMonth;
use App\Models\PregnancyWeek;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PregnancyController extends Controller
{
    public function index(Request $request): View
    {
        $pregnancies = $request->user()->pregnancies()->paginate(10);

        return view('pregnancies.index', compact('pregnancies'));
    }

    public function create(): View
    {
        return view('pregnancies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'due_date' => ['required', 'date'],
            'last_period_date' => ['nullable', 'date', 'before_or_equal:today'],
            'conception_date' => ['nullable', 'date', 'before_or_equal:today'],
            'baby_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->pregnancies()->create([
            ...$validated,
            'status' => 'active',
        ]);

        return redirect()->route('dashboard')->with('success', 'Hamilelik kaydınız başarıyla oluşturuldu.');
    }

    public function show(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $weekInfo = PregnancyWeek::forWeek($pregnancy->current_week ?? 1)->first();

        // Hamilelik ayları ve mevcut ay
        $currentMonth = PregnancyMonth::getCurrentMonth($pregnancy->current_week ?? 1);
        $currentMonthInfo = PregnancyMonth::getForMonth($currentMonth);
        $pregnancyMonths = PregnancyMonth::orderBy('month_number')->get();

        return view('pregnancies.show', compact('pregnancy', 'weekInfo', 'currentMonthInfo', 'pregnancyMonths', 'currentMonth'));
    }

    public function edit(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('update', $pregnancy);

        return view('pregnancies.edit', compact('pregnancy'));
    }

    public function update(Request $request, Pregnancy $pregnancy): RedirectResponse
    {
        $this->authorize('update', $pregnancy);

        $validated = $request->validate([
            'due_date' => ['required', 'date'],
            'last_period_date' => ['nullable', 'date'],
            'conception_date' => ['nullable', 'date'],
            'baby_name' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,completed,lost'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $pregnancy->update($validated);

        return redirect()->route('pregnancies.show', $pregnancy)->with('success', 'Hamilelik kaydı güncellendi.');
    }

    public function destroy(Pregnancy $pregnancy): RedirectResponse
    {
        $this->authorize('delete', $pregnancy);

        $pregnancy->delete();

        return redirect()->route('dashboard')->with('success', 'Hamilelik kaydı silindi.');
    }

    public function week(Pregnancy $pregnancy, int $week): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $weekInfo = PregnancyWeek::forWeek($week)->first();

        if (! $weekInfo) {
            return redirect()->route('pregnancies.show', $pregnancy)->with('error', 'Bu hafta için bilgi bulunamadı.');
        }

        return view('pregnancies.week', compact('pregnancy', 'weekInfo'));
    }
}
