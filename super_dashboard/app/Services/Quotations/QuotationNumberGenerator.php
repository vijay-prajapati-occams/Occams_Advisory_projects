<?php

namespace App\Services\Quotations;

use App\Models\Agency;
use App\Models\Quotation;
use Illuminate\Support\Facades\DB;

/**
 * Issues quotation numbers per agency and year: Q-2026-0001, Q-2026-0002, …
 *
 * Must be called inside a transaction. The agency row is locked for the rest of that
 * transaction, so two people saving a quotation for the same agency at the same moment
 * queue up instead of drawing the same number.
 */
final class QuotationNumberGenerator
{
    public function next(Agency $agency, ?int $year = null): string
    {
        $this->lock($agency);

        $prefix = sprintf('Q-%d-', $year ?? (int) now()->format('Y'));

        // Soft-deleted quotations keep their number (the unique index still covers them).
        $last = Quotation::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->where('number', 'like', $prefix.'%')
            ->pluck('number')
            ->map(fn (string $number) => (int) substr($number, strlen($prefix)))
            ->max() ?? 0;

        return $prefix.str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
    }

    /** The next version of an existing number (revisions): highest stored version + 1. */
    public function nextVersion(Agency $agency, string $number): int
    {
        $this->lock($agency);

        return 1 + (int) Quotation::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->where('number', $number)
            ->max('version');
    }

    private function lock(Agency $agency): void
    {
        if (DB::transactionLevel() === 0) {
            throw new \LogicException('Quotation numbers must be generated inside a database transaction.');
        }

        Agency::query()->withTrashed()->whereKey($agency->getKey())->lockForUpdate()->value('id');
    }
}
