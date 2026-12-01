<?php

namespace App\Http\Controllers;

use App\Models\Pregnancy;
use App\Models\PregnancyChecklistItem;
use App\Models\PregnancyMilestone;
use App\Models\PregnancyWeek;
use App\Services\PregnancyAlertService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $pregnancy = $user->activePregnancy();

        if (! $pregnancy) {
            return redirect()->route('pregnancies.create')
                ->with('info', 'Hamilelik bilgilerinizi ekleyerek takibinize başlayın.');
        }

        $upcomingAppointments = $pregnancy->appointments()
            ->where('appointment_date', '>=', now())
            ->where('status', 'scheduled')
            ->limit(5)
            ->get();

        $recentHealthLogs = $pregnancy->healthLogs()->limit(5)->get();

        // Sağlık analizi ve uyarılar
        $alertService = new PregnancyAlertService;
        $healthAlerts = $alertService->analyzeHealth($pregnancy);
        $emergencyWarnings = PregnancyAlertService::getEmergencyWarnings();

        // Bu haftanın uyarıları ve bilgileri
        $currentWeekInfo = PregnancyWeek::forWeek($pregnancy->current_week ?? 1)->first();

        // Trimester bazlı kontrol listesi
        $checklistItems = PregnancyChecklistItem::getForTrimester($pregnancy->trimester ?? 1);
        $completedIds = $pregnancy->checklistCompletions()->whereNotNull('completed_at')->pluck('pregnancy_checklist_item_id')->toArray();

        // Yaklaşan önemli tarihler
        $upcomingMilestones = PregnancyMilestone::upcoming($pregnancy->current_week ?? 1)->limit(5)->get();

        // Hatırlatmalar
        $upcomingReminders = $pregnancy->reminders()->limit(5)->get();

        return view('dashboard', compact(
            'pregnancy',
            'upcomingAppointments',
            'recentHealthLogs',
            'healthAlerts',
            'emergencyWarnings',
            'currentWeekInfo',
            'checklistItems',
            'completedIds',
            'upcomingMilestones',
            'upcomingReminders'
        ));
    }
}
