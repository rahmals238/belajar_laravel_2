<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        /*
        ==========================================
        1. Analisis Sentimen Rating
        ==========================================
        */

        $positive = DB::table('reviews')
            ->whereIn('rating', [4, 5])
            ->count();

        $neutral = DB::table('reviews')
            ->where('rating', 3)
            ->count();

        $negative = DB::table('reviews')
            ->whereIn('rating', [1, 2])
            ->count();

        /*
        ==========================================
        2. Statistik Kupon
        ==========================================
        */

        $activeCoupons = DB::table('coupons')
            ->where('expires_at', '>', now())
            ->count();

        $expiredCoupons = DB::table('coupons')
            ->where('expires_at', '<=', now())
            ->count();

        $couponUsage = DB::table('coupons')
            ->sum('used_count');

        return view('reports.index', compact(
            'positive',
            'neutral',
            'negative',
            'activeCoupons',
            'expiredCoupons',
            'couponUsage'
        ));
    }
}