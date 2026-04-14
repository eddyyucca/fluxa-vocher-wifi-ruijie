<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Support\VoucherImportMapper;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;

class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $this->refreshExpiredStatuses();

        $query = Voucher::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('plan_key')) {
            $query->where('plan_key', $request->plan_key);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('user_group', 'like', "%{$search}%");
            });
        }

        $vouchers = $query->orderByRaw("CASE WHEN status = 'ready' THEN 1 WHEN status = 'sold' THEN 2 WHEN status = 'used' THEN 3 ELSE 4 END")
            ->orderBy('expired_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $plans = config('voucher.plans');

        return view('vouchers.index', compact('vouchers', 'plans'));
    }

    public function importForm(): View
    {
        return view('vouchers.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'voucher_file' => ['required', 'file', 'mimes:xlsx,csv,txt'],
        ]);

        $file = $request->file('voucher_file');
        $extension = strtolower($file->getClientOriginalExtension());

        try {
            $rows = $this->extractRows($file->getRealPath(), $extension);
        } catch (\Throwable $th) {
            return back()->with('error', 'File gagal dibaca: ' . $th->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'File tidak memiliki data voucher.');
        }

        $header = array_map(fn ($v) => trim((string) $v), $rows[0]);
        $normalized = array_map(fn ($v) => Str::lower(trim((string) $v)), $header);

        $columnMap = [
            'voucher_code' => $this->findIndex($normalized, ['voucher code', 'code', 'voucher', 'kode voucher']),
            'user_group' => $this->findIndex($normalized, ['user group', 'group', 'paket']),
            'status' => $this->findIndex($normalized, ['status']),
            'price' => $this->findIndex($normalized, ['price', 'harga']),
            'period' => $this->findIndex($normalized, ['period']),
            'created_at' => $this->findIndex($normalized, ['created at']),
            'activated_at' => $this->findIndex($normalized, ['activated at']),
            'expired_at' => $this->findIndex($normalized, ['expired at', 'expired_at']),
            'disabled' => $this->findIndex($normalized, ['disabled']),
            'devices' => $this->findIndex($normalized, ['devices']),
            'mac_binding' => $this->findIndex($normalized, ['mac binding']),
            'traffic' => $this->findIndex($normalized, ['traffic used/total']),
            'limit' => $this->findIndex($normalized, ['upload/download limit']),
        ];

        if ($columnMap['voucher_code'] === null) {
            return back()->with('error', 'Kolom Voucher code tidak ditemukan.');
        }

        $imported = 0;
        $skipped = 0;
        $lineEmpty = 0;

        DB::beginTransaction();

        try {
            foreach (array_slice($rows, 1) as $row) {
                $code = trim((string) ($row[$columnMap['voucher_code']] ?? ''));
                if ($code === '') {
                    $lineEmpty++;
                    continue;
                }

                if (Voucher::where('code', $code)->exists()) {
                    $skipped++;
                    continue;
                }

                $userGroup = $this->getRowValue($row, $columnMap['user_group']);
                $period = $this->getRowValue($row, $columnMap['period']);
                $price = $this->cleanPrice($this->getRowValue($row, $columnMap['price']));
                $planKey = VoucherImportMapper::detectPlanKey($userGroup, $period, (string) $price);
                $plan = config('voucher.plans.' . $planKey, []);
                $expiredAt = $this->parseDate($this->getRowValue($row, $columnMap['expired_at']));
                $sourceStatus = $this->getRowValue($row, $columnMap['status']);
                $status = VoucherImportMapper::detectStatus($sourceStatus, $this->getRowValue($row, $columnMap['expired_at']));

                if ($expiredAt && $expiredAt->isPast() && $status !== 'used') {
                    $status = 'expired';
                }

                Voucher::create([
                    'code' => $code,
                    'plan_key' => $planKey,
                    'plan_name' => $plan['name'] ?? ($userGroup ?: 'Voucher Lainnya'),
                    'user_group' => $userGroup,
                    'period_label' => $period,
                    'duration_days' => $plan['days'] ?? $this->extractDays($period),
                    'price' => $price > 0 ? $price : ($plan['price'] ?? 0),
                    'status' => $status,
                    'source_status' => $sourceStatus,
                    'disabled' => $this->getRowValue($row, $columnMap['disabled']),
                    'devices' => $this->getRowValue($row, $columnMap['devices']),
                    'mac_binding' => $this->getRowValue($row, $columnMap['mac_binding']),
                    'traffic_info' => $this->getRowValue($row, $columnMap['traffic']),
                    'speed_limit' => $this->getRowValue($row, $columnMap['limit']),
                    'source_created_at' => $this->parseDate($this->getRowValue($row, $columnMap['created_at'])),
                    'source_activated_at' => $this->parseDate($this->getRowValue($row, $columnMap['activated_at'])),
                    'expired_at' => $expiredAt,
                    'used_at' => $status === 'used' ? ($this->parseDate($this->getRowValue($row, $columnMap['activated_at'])) ?: now()) : null,
                    'source_file' => $file->getClientOriginalName(),
                ]);

                $imported++;
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', 'Import gagal: ' . $th->getMessage());
        }

        return redirect()->route('vouchers.index')->with(
            'success',
            "Import selesai dari {$file->getClientOriginalName()}. {$imported} voucher masuk, {$skipped} kode duplikat dilewati, {$lineEmpty} baris kosong diabaikan."
        );
    }

    public function ready(Request $request): View
    {
        $this->refreshExpiredStatuses();

        $planKey = $request->get('plan_key');

        $vouchers = Voucher::where('status', 'ready')
            ->when($planKey, fn ($q) => $q->where('plan_key', $planKey))
            ->orderBy('expired_at')
            ->orderBy('code')
            ->paginate(20)
            ->withQueryString();

        $plans = config('voucher.plans');

        return view('vouchers.ready', compact('vouchers', 'plans', 'planKey'));
    }

    public function sell(Request $request, Voucher $voucher): RedirectResponse
    {
        $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($voucher->status !== 'ready') {
            return back()->with('error', 'Voucher ini tidak lagi ready.');
        }

        $voucher->update([
            'status' => 'sold',
            'sold_at' => now(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Voucher berhasil diberikan ke user.');
    }

    public function markUsed(Voucher $voucher): RedirectResponse
    {
        if (! in_array($voucher->status, ['sold', 'ready'], true)) {
            return back()->with('error', 'Voucher tidak bisa diubah menjadi terpakai.');
        }

        $voucher->update([
            'status' => 'used',
            'used_at' => now(),
            'sold_at' => $voucher->sold_at ?? now(),
        ]);

        return back()->with('success', 'Voucher ditandai sebagai terpakai.');
    }

    public function markReady(Voucher $voucher): RedirectResponse
    {
        $voucher->update([
            'status' => 'ready',
            'sold_at' => null,
            'used_at' => null,
            'customer_name' => null,
            'customer_phone' => null,
            'notes' => null,
        ]);

        return back()->with('success', 'Voucher dikembalikan ke status ready.');
    }

    private function extractRows(string $path, string $extension): array
    {
        if (in_array($extension, ['xlsx', 'csv'], true)) {
            $spreadsheet = IOFactory::load($path);
            $sheet = $spreadsheet->getActiveSheet();
            return $sheet->toArray('', true, true, false);
        }

        $rows = [];
        $handle = fopen($path, 'r');
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }

    private function findIndex(array $normalizedHeaders, array $targets): ?int
    {
        foreach ($targets as $target) {
            $index = array_search(Str::lower($target), $normalizedHeaders, true);
            if ($index !== false) {
                return $index;
            }
        }

        return null;
    }

    private function getRowValue(array $row, ?int $index): ?string
    {
        if ($index === null) {
            return null;
        }

        $value = $row[$index] ?? null;
        if ($value === '' || $value === '-') {
            return null;
        }

        return trim((string) $value);
    }

    private function parseDate(?string $value): ?Carbon
    {
        if ($value === null || trim($value) === '' || trim($value) === '-') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable $th) {
            return null;
        }
    }

    private function cleanPrice(?string $value): float
    {
        $raw = preg_replace('/[^0-9]/', '', (string) $value);
        return $raw === '' ? 0 : (float) $raw;
    }

    private function extractDays(?string $value): int
    {
        if ($value === null) {
            return 0;
        }

        preg_match('/(\d+)/', $value, $matches);
        return isset($matches[1]) ? (int) $matches[1] : 0;
    }

    private function refreshExpiredStatuses(): void
    {
        Voucher::whereNotNull('expired_at')
            ->where('status', '!=', 'used')
            ->where('expired_at', '<', now())
            ->update(['status' => 'expired']);
    }
}
