<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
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

        $statusChart = [
            'ready' => $ready,
            'sold' => $sold,
            'used' => $used,
            'expired' => $expired,
        ];

        $periodType = $request->input('period_type', 'month');
        if (! in_array($periodType, ['week', 'month'], true)) {
            $periodType = 'month';
        }

        $selectedWeek = $request->input('week', now()->format('o-\WW'));
        $selectedMonth = $request->input('month', now()->format('Y-m'));

        if ($periodType === 'week') {
            try {
                preg_match('/^(?<year>\d{4})-W(?<week>\d{2})$/', $selectedWeek, $matches);

                if (! isset($matches['year'], $matches['week'])) {
                    throw new \InvalidArgumentException('Format minggu tidak valid.');
                }

                $periodStart = Carbon::now()->setISODate((int) $matches['year'], (int) $matches['week'])->startOfWeek();
            } catch (\Throwable $th) {
                $selectedWeek = now()->format('o-\WW');
                preg_match('/^(?<year>\d{4})-W(?<week>\d{2})$/', $selectedWeek, $matches);
                $periodStart = Carbon::now()->setISODate((int) $matches['year'], (int) $matches['week'])->startOfWeek();
            }

            $periodEnd = $periodStart->copy()->endOfWeek();
            $periodLabel = 'Minggu ' . $periodStart->translatedFormat('d M Y') . ' - ' . $periodEnd->translatedFormat('d M Y');
        } else {
            try {
                $periodStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
            } catch (\Throwable $th) {
                $selectedMonth = now()->format('Y-m');
                $periodStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
            }

            $periodEnd = $periodStart->copy()->endOfMonth();
            $periodLabel = 'Bulan ' . $periodStart->translatedFormat('F Y');
        }

        $periodSold = Voucher::whereBetween('sold_at', [$periodStart, $periodEnd])->count();
        $periodUsed = Voucher::whereBetween('used_at', [$periodStart, $periodEnd])->count();
        $periodRevenue = (float) Voucher::whereBetween('sold_at', [$periodStart, $periodEnd])->sum('price');

        $periodRevenueChart = Voucher::whereBetween('sold_at', [$periodStart, $periodEnd])
            ->selectRaw("DATE(sold_at) as period")
            ->selectRaw('SUM(price) as total')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $planRevenue = Voucher::whereBetween('sold_at', [$periodStart, $periodEnd])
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
            'statusChart',
            'periodType',
            'selectedWeek',
            'selectedMonth',
            'periodLabel',
            'periodSold',
            'periodUsed',
            'periodRevenue',
            'periodRevenueChart',
            'planRevenue',
            'expiringSoon'
        ));
    }
}
