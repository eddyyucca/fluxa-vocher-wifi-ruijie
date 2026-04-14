<?php

namespace App\Support;

class VoucherImportMapper
{
    public static function detectPlanKey(?string $userGroup, ?string $period, ?string $price): ?string
    {
        $group = strtolower(trim((string) $userGroup));
        $period = strtolower(trim((string) $period));
        $price = preg_replace('/[^0-9]/', '', (string) $price);

        if (in_array($group, ['3hari', '3 hari'], true) || in_array($period, ['3days', '3 days'], true) || $price === '15000') {
            return '3_hari';
        }

        if (in_array($group, ['7hari', '7 hari'], true) || in_array($period, ['7days', '7 days'], true) || $price === '30000') {
            return '7_hari';
        }

        if (in_array($group, ['1bulan', '30hari', '30 hari', '1 bulan'], true) || in_array($period, ['30days', '30 days'], true) || $price === '100000') {
            return '30_hari';
        }

        return null;
    }

    public static function detectStatus(?string $sourceStatus, ?string $expiredAt): string
    {
        $status = strtolower(trim((string) $sourceStatus));
        $expiredAt = trim((string) $expiredAt);

        if ($status === 'expired') {
            return 'expired';
        }

        if ($status === 'in use') {
            return 'used';
        }

        return 'ready';
    }
}
