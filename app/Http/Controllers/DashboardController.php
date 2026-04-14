<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Voucher::whereNotNull('expired_at')
            ->where('status', '!=', 'used')
            ->where('expired_at', '<', now())
            ->update(['status' => 'expired']);

        $today = Carbon::today();

        $total = Voucher::count();
        $ready = Voucher::where('status', 'ready')->count();
        $sold = Voucher::where('status', 'sold')->count();
        $used = Voucher::where('status', 'used')->count();
        $expired = Voucher::where('status', 'expired')->count();
        $revenue = (float) Voucher::whereIn('status', ['sold', 'used'])->sum('price');

        $planSummary = Voucher::select('plan_name', 'plan_key')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'ready' THEN 1 ELSE 0 END) as ready")
            ->selectRaw("SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) as sold")
            ->selectRaw("SUM(CASE WHEN status = 'used' THEN 1 ELSE 0 END) as used")
            ->selectRaw("SUM(CASE WHEN status = 'expired' THEN 1 ELSE 0 END) as expired")
            ->groupBy('plan_name', 'plan_key')
            ->orderBy('duration_days')
            ->get();

        $monthlyRevenue = Voucher::whereNotNull('sold_at')
            ->selectRaw("DATE_FORMAT(sold_at, '%Y-%m') as period")
            ->selectRaw('SUM(price) as total')
            ->groupBy('period')
            ->orderBy('period')
            ->limit(12)
            ->get();

        $planRevenue = Voucher::whereIn('status', ['sold', 'used'])
            ->selectRaw('COALESCE(plan_name, user_group, "Lainnya") as label')
            ->selectRaw('SUM(price) as total')
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $expiringSoon = Voucher::where('status', 'ready')
            ->whereNotNull('expired_at')
            ->whereBetween('expired_at', [$today, $today->copy()->addDays(7)->endOfDay()])
            ->orderBy('expired_at')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'total',
            'ready',
            'sold',
            'used',
            'expired',
            'revenue',
            'planSummary',
            'monthlyRevenue',
            'planRevenue',
            'expiringSoon'
        ));
    }
}
