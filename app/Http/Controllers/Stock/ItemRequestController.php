<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequestOrder;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Notifications\GeneralAppNotification;
use App\Services\AuditService;
use App\Services\DocumentNumberService;
use App\Services\StockService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ItemRequest::with(['user', 'department', 'lines.item'])->latest();

        // If staff or technician, show their own requests
        if ($user->isStaff() || $user->isTechnician()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('stock.requests.index', compact('requests'));
    }

    public function create(): View
    {
        $items = Item::with(['unit', 'location'])->where('current_stock', '>', 0)->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $requestNumber = DocumentNumberService::generate('REQ');

        return view('stock.requests.create', compact('items', 'departments', 'requestNumber'));
    }

    public function store(ItemRequestOrder $request): RedirectResponse
    {
        return DB::transaction(function () use ($request) {
            $user = $request->user();
            $reqNumber = DocumentNumberService::generate('REQ');

            $itemRequest = ItemRequest::create([
                'request_number' => $reqNumber,
                'user_id' => $user->id,
                'department_id' => $request->department_id ?? $user->department_id,
                'purpose' => $request->purpose,
                'reason' => $request->reason,
                'requested_date' => $request->requested_date,
                'status' => 'pending',
            ]);

            foreach ($request->input('items', []) as $line) {
                ItemRequestLine::create([
                    'item_request_id' => $itemRequest->id,
                    'item_id' => $line['item_id'],
                    'quantity_requested' => $line['quantity_requested'],
                    'quantity_approved' => 0,
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            AuditService::log('item_request_created', $itemRequest, null, $itemRequest->toArray());

            return redirect()->route('stock.requests.show', $itemRequest->id)
                ->with('success', "Permintaan barang #{$reqNumber} berhasil diajukan dan sedang menunggu verifikasi Admin Gudang.");
        });
    }

    public function show(ItemRequest $itemRequest): View
    {
        $itemRequest->load(['user', 'department', 'verifier', 'lines.item.unit', 'outbound.items']);
        return view('stock.requests.show', compact('itemRequest'));
    }

    /**
     * Admin view to verify and approve/reject item requests
     */
    public function verification(Request $request): View
    {
        $query = ItemRequest::with(['user', 'department', 'lines.item.unit'])
            ->whereIn('status', ['pending', 'verified', 'approved'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(15)->withQueryString();
        return view('stock.requests.verification', compact('requests'));
    }

    public function processVerification(Request $request, ItemRequest $itemRequest): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['nullable', 'required_if:action,reject', 'string'],
            'lines' => ['nullable', 'array'],
            'lines.*.approved_quantity' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->action === 'reject') {
            $itemRequest->update([
                'status' => 'rejected',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'rejection_reason' => $request->rejection_reason,
            ]);

            // Notify user
            $itemRequest->user->notify(new GeneralAppNotification(
                'Permintaan Barang Ditolak',
                "Permintaan #{$itemRequest->request_number} ditolak: {$request->rejection_reason}",
                route('stock.requests.show', $itemRequest->id),
                'danger'
            ));

            AuditService::log('item_request_rejected', $itemRequest, null, ['reason' => $request->rejection_reason]);

            return redirect()->route('stock.requests.verification')
                ->with('success', "Permintaan #{$itemRequest->request_number} telah ditolak.");
        }

        // Approve and create outbound
        try {
            DB::transaction(function () use ($request, $itemRequest) {
                $outboundItems = [];

                foreach ($request->input('lines', []) as $lineId => $data) {
                    $line = ItemRequestLine::where('id', $lineId)->where('item_request_id', $itemRequest->id)->firstOrFail();
                    $qtyApproved = (float) ($data['approved_quantity'] ?? $line->quantity_requested);

                    $line->update(['quantity_approved' => $qtyApproved]);

                    if ($qtyApproved > 0) {
                        $outboundItems[] = [
                            'item_id' => $line->item_id,
                            'quantity' => $qtyApproved,
                            'notes' => "Pemenuhan permintaan #{$itemRequest->request_number}",
                        ];
                    }
                }

                if (empty($outboundItems)) {
                    throw new Exception("Jumlah barang yang disetujui harus lebih dari 0.");
                }

                // Create outbound transaction
                $outbound = $this->stockService->recordOutbound([
                    'item_request_id' => $itemRequest->id,
                    'recipient_id' => $itemRequest->user_id,
                    'date' => now()->toDateString(),
                    'notes' => "Pengeluaran untuk Permintaan #{$itemRequest->request_number} ({$itemRequest->purpose})",
                ], $outboundItems, $request->user());

                $itemRequest->update([
                    'status' => 'completed',
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                // Notify requester
                $itemRequest->user->notify(new GeneralAppNotification(
                    'Permintaan Barang Selesai Diproses',
                    "Barang untuk permintaan #{$itemRequest->request_number} telah dikeluarkan (#{$outbound->document_number}).",
                    route('stock.requests.show', $itemRequest->id),
                    'success'
                ));

                AuditService::log('item_request_approved_and_outbound', $itemRequest, null, ['outbound' => $outbound->document_number]);
            });

            return redirect()->route('stock.requests.verification')
                ->with('success', "Permintaan #{$itemRequest->request_number} berhasil disetujui dan pengeluaran barang (Outbound) otomatis selesai dicatat.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memverifikasi permintaan: ' . $e->getMessage());
        }
    }
}
