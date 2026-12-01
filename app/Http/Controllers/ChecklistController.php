<?php

namespace App\Http\Controllers;

use App\Models\Pregnancy;
use App\Models\PregnancyChecklistCompletion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function toggle(Request $request, Pregnancy $pregnancy, int $item): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $completion = PregnancyChecklistCompletion::firstOrCreate(
            [
                'pregnancy_id' => $pregnancy->id,
                'pregnancy_checklist_item_id' => $item,
            ],
            ['completed_at' => null]
        );

        $completion->completed_at = $completion->completed_at ? null : now();
        $completion->save();

        return redirect()->back()->with('success', $completion->completed_at ? 'Görev tamamlandı.' : 'Görev tamamlanmadı olarak işaretlendi.');
    }
}
