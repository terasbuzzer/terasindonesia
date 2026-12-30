<?php

namespace App\Services;

use App\Models\Bast;
use App\Models\Invoice;
use App\Models\Project;
use Carbon\Carbon;

class DocumentNumberService
{
    public static function nextInvoiceNumber(?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'INV/TB/' . $date->format('Ym') . '/';

        $latest = Invoice::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $seq = $latest ? ((int) substr($latest, strrpos($latest, '/') + 1)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    public static function nextBastNumber(?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'BAST/TB/' . $date->format('Ym') . '/';

        $latest = Bast::where('bast_number', 'like', $prefix . '%')
            ->orderByDesc('bast_number')
            ->value('bast_number');

        $seq = $latest ? ((int) substr($latest, strrpos($latest, '/') + 1)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    public static function nextProjectCode(?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'PRJ-' . $date->format('Ym') . '-';

        $latest = Project::where('code', 'like', $prefix . '%')
            ->orderByDesc('code')
            ->value('code');

        $seq = $latest ? ((int) substr($latest, strrpos($latest, '-') + 1)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
