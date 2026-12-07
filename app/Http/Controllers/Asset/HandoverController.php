<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\AssetLoan;
use App\Models\AssetTransfer;
use App\Models\HandoverDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HandoverController extends Controller
{
    public function index(Request $request): View
    {
        $query = HandoverDocument::with(['handedBy', 'receivedBy'])->latest();

        if ($request->filled('type')) {
            $query->where('document_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('document_number', 'like', "%{$search}%");
        }

        $documents = $query->paginate(15)->withQueryString();

        return view('assets.handovers.index', compact('documents'));
    }

    public function show(HandoverDocument $handover): View
    {
        $handover->load(['handedBy', 'receivedBy']);

        $reference = null;
        if ($handover->document_type === 'loan' || $handover->document_type === 'return') {
            $reference = AssetLoan::with('asset.category', 'asset.location')->find($handover->reference_id);
        } elseif ($handover->document_type === 'transfer') {
            $reference = AssetTransfer::with('asset.category', 'fromLocation', 'toLocation')->find($handover->reference_id);
        }

        return view('assets.handovers.show', compact('handover', 'reference'));
    }

    public function printPdf(HandoverDocument $handover): Response
    {
        $handover->load(['handedBy', 'receivedBy']);

        $reference = null;
        if ($handover->document_type === 'loan' || $handover->document_type === 'return') {
            $reference = AssetLoan::with('asset.category', 'asset.location')->find($handover->reference_id);
        } elseif ($handover->document_type === 'transfer') {
            $reference = AssetTransfer::with('asset.category', 'fromLocation', 'toLocation')->find($handover->reference_id);
        }

        $pdf = Pdf::loadView('assets.handovers.pdf', compact('handover', 'reference'));
        $safeNumber = str_replace(['/', '\\'], '-', $handover->document_number);
        return $pdf->download("BeritaAcara-{$safeNumber}.pdf");
    }
}
