<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('home');
    }

    /**
     * Tahmini doğum tarihi hesapla (son adet tarihine göre - Naegele kuralı)
     */
    public static function calculateDueDate(string $lastPeriodDate): Carbon
    {
        return Carbon::parse($lastPeriodDate)->addDays(280);
    }
}
