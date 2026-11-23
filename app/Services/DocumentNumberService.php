<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\AssetTransfer;
use App\Models\DamageReport;
use App\Models\DisposalProposal;
use App\Models\HandoverDocument;
use App\Models\Inbound;
use App\Models\ItemRequest;
use App\Models\MaintenanceTicket;
use App\Models\Outbound;
use App\Models\StockOpname;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    /**
     * Generate document number format: PREFIX/YYYY/MM/XXXX
     * For assets: AST-YYYY-XXXXX
     */
    public static function generate(string $type): string
    {
        $now = Carbon::now('Asia/Jakarta');
        $year = $now->format('Y');
        $month = $now->format('m');

        if ($type === 'AST') {
            $prefix = "AST-{$year}-";
            $latest = Asset::where('asset_code', 'like', "{$prefix}%")
                ->orderByDesc('id')
                ->value('asset_code');

            $number = 1;
            if ($latest && preg_match('/AST-\d{4}-(\d+)/', $latest, $matches)) {
                $number = (int) $matches[1] + 1;
            }

            return $prefix . str_pad((string) $number, 5, '0', STR_PAD_LEFT);
        }

        $pattern = "{$type}/{$year}/{$month}/";

        $count = match ($type) {
            'INB' => Inbound::where('document_number', 'like', "{$pattern}%")->count(),
            'REQ' => ItemRequest::where('request_number', 'like', "{$pattern}%")->count(),
            'OUT' => Outbound::where('document_number', 'like', "{$pattern}%")->count(),
            'LND' => AssetLoan::where('loan_number', 'like', "{$pattern}%")->count(),
            'TRF' => AssetTransfer::where('transfer_number', 'like', "{$pattern}%")->count(),
            'BA'  => HandoverDocument::where('document_number', 'like', "{$pattern}%")->count(),
            'DMG' => DamageReport::where('report_number', 'like', "{$pattern}%")->count(),
            'MTC' => MaintenanceTicket::where('ticket_number', 'like', "{$pattern}%")->count(),
            'DSP' => DisposalProposal::where('proposal_number', 'like', "{$pattern}%")->count(),
            'SOP' => StockOpname::where('opname_number', 'like', "{$pattern}%")->count(),
            default => 0,
        };

        $seq = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
        return "{$pattern}{$seq}";
    }
}
