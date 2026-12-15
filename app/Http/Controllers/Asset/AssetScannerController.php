<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetScannerController extends Controller
{
    public function index(): View
    {
        return view('assets.scanner');
    }

    public function lookup(Request $request): JsonResponse
    {
        $code = trim($request->input('code', ''));

        // Handle URL formatted codes (e.g. http://localhost:8000/scan/AST-2026-00001)
        if (str_contains($code, '/scan/')) {
            $parts = explode('/scan/', $code);
            $code = trim(explode('?', end($parts))[0], '/');
        }

        $asset = Asset::with(['category', 'location', 'department', 'pic', 'activeLoan.user'])
            ->where('asset_code', $code)
            ->orWhere('serial_number', $code)
            ->first();

        if (!$asset && $code !== '') {
            $asset = Asset::with(['category', 'location', 'department', 'pic', 'activeLoan.user'])
                ->where(function ($q) use ($code) {
                    $q->where('asset_code', 'like', "%{$code}%")
                      ->orWhere('serial_number', 'like', "%{$code}%")
                      ->orWhere('name', 'like', "%{$code}%")
                      ->orWhere('brand_model', 'like', "%{$code}%")
                      ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$code}%"));
                })
                ->first();
        }

        if (!$asset) {
            return response()->json([
                'success' => false,
                'message' => "Aset dengan kode atau kata kunci '{$code}' tidak ditemukan di sistem.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'asset' => [
                'id' => $asset->id,
                'code' => $asset->asset_code,
                'name' => $asset->name,
                'category' => $asset->category?->name ?? '-',
                'brand_model' => $asset->brand_model ?? '-',
                'location' => $asset->location?->full_location ?? '-',
                'status' => $asset->status,
                'condition' => $asset->condition,
                'pic' => $asset->pic?->name ?? '-',
                'active_loan' => $asset->activeLoan ? [
                    'id' => $asset->activeLoan->id,
                    'loan_number' => $asset->activeLoan->loan_number,
                    'borrower' => $asset->activeLoan->user->name,
                    'loan_date' => $asset->activeLoan->loan_date->translatedFormat('d M Y'),
                    'expected_return' => $asset->activeLoan->expected_return_date->translatedFormat('d M Y'),
                ] : null,
                'routes' => [
                    'show' => route('assets.show', $asset->id),
                    'loan' => route('assets.loans.create', ['asset_id' => $asset->id]),
                    'transfer' => route('assets.transfers.create', ['asset_id' => $asset->id]),
                    'damage' => route('maintenance.damage-reports.create', ['asset_id' => $asset->id]),
                ],
            ],
        ]);
    }
}
