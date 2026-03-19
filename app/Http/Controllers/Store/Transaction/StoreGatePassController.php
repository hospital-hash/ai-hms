<?php

namespace App\Http\Controllers;

use App\Models\StoreGatePass;
use App\Models\StoreGatePassItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StoreGatePassController extends Controller
{
    // ── Index ──────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = StoreGatePass::with('items')
            ->orderBy('id', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('pass_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('pass_date', '<=', $request->to_date);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('pass_no', 'like', "%$s%")
                  ->orWhere('vendor', 'like', "%$s%")
                  ->orWhere('carrier_name', 'like', "%$s%");
            });
        }

        $passes = $query->paginate(20)->withQueryString();

        return view('store.gatepass.index', compact('passes'));
    }

    // ── Create / Show Form ─────────────────────────────────────────────────────

    public function create()
    {
        $passNo = StoreGatePass::generatePassNo();
        return view('store.gatepass.create', compact('passNo'));
    }

    // ── AJAX: Search Items from GRN Batches ────────────────────────────────────

    public function search(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $items = DB::table('store_grn_batches')
            ->where(function ($q) use ($keyword) {
                $q->where('item_name', 'like', "%$keyword%")
                  ->orWhere('item_code', 'like', "%$keyword%")
                  ->orWhere('batch_no', 'like', "%$keyword%")
                  ->orWhere('model_no', 'like', "%$keyword%");
            })
            ->select('id', 'item_code', 'item_name', 'batch_no',
                     'model_no', 'company_name as company_brand',
                     'total_quantity', 'item_unit_name')
            ->orderBy('item_name')
            ->limit(15)
            ->get();

        return response()->json($items);
    }

    // ── Save Gate Pass ─────────────────────────────────────────────────────────

    public function save(Request $request)
    {
        $request->validate([
            'vendor'       => 'required|string|max:200',
            'from_store'   => 'required|string|max:200',
            'pass_date'    => 'required|date',
            'purpose'      => 'required|string',
            'item_id'      => 'required|array|min:1',
            'item_id.*'    => 'required|integer|exists:store_grn_batches,id',
            'qty.*'        => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            $pass = StoreGatePass::create([
                'pass_no'              => StoreGatePass::generatePassNo(),
                'pass_type'            => 'OUT',
                'vendor'               => $request->vendor,
                'from_store'           => $request->from_store,
                'purpose'              => $request->purpose,
                'vehicle_no'           => $request->vehicle_no,
                'carrier_name'         => $request->carrier_name,
                'contact_no'           => $request->contact_no,
                'pass_date'            => $request->pass_date,
                'expected_return_date' => $request->expected_return_date,
                'status'               => 'OUT',
                'remarks'              => $request->remarks,
                'created_by'           => Auth::id(),
            ]);

            foreach ($request->item_id as $index => $grnId) {
                StoreGatePassItem::create([
                    'gate_pass_id'  => $pass->id,
                    'grn_batch_id'  => $grnId,
                    'item_code'     => $request->item_code[$index] ?? null,
                    'item_name'     => $request->item_name[$index] ?? '',
                    'batch_no'      => $request->batch[$index] ?? null,
                    'model_no'      => $request->model[$index] ?? null,
                    'brand'         => $request->brand[$index] ?? null,
                    'serial_no'     => $request->serial_no[$index] ?? null,
                    'qty_sent'      => $request->qty[$index] ?? 1,
                    'qty_returned'  => 0,
                    'repair_status' => $request->repair[$index] ?? 'REPAIR',
                    'item_remarks'  => $request->item_remarks[$index] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('gatepass.print', $pass->id)
                ->with('success', "Gate Pass {$pass->pass_no} created successfully.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Error saving gate pass: ' . $e->getMessage());
        }
    }

    // ── Show Single Gate Pass ──────────────────────────────────────────────────

    public function show($id)
    {
        $pass = StoreGatePass::with('items')->findOrFail($id);
        return view('store.gatepass.show', compact('pass'));
    }

    // ── Print Gate Pass ────────────────────────────────────────────────────────

    public function print($id)
    {
        $pass = StoreGatePass::with('items')->findOrFail($id);
        return view('store.gatepass.print', compact('pass'));
    }

    // ── Return Items Form ──────────────────────────────────────────────────────

    public function returnForm($id)
    {
        $pass = StoreGatePass::with('items')->findOrFail($id);

        if (!in_array($pass->status, ['OUT', 'PARTIALLY_RETURNED'])) {
            return back()->with('error', 'This gate pass cannot accept returns in its current status.');
        }

        return view('store.gatepass.return', compact('pass'));
    }

    // ── Save Return ────────────────────────────────────────────────────────────

    public function returnSave(Request $request, $id)
    {
        $pass = StoreGatePass::with('items')->findOrFail($id);

        $request->validate([
            'return_qty'   => 'required|array',
            'return_qty.*' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $allReturned = true;

            foreach ($pass->items as $item) {
                $returnQty = (float) ($request->return_qty[$item->id] ?? 0);

                if ($returnQty > 0) {
                    $newReturned = $item->qty_returned + $returnQty;
                    $item->update([
                        'qty_returned'  => min($newReturned, $item->qty_sent),
                        'repair_status' => $request->repair_status[$item->id] ?? $item->repair_status,
                        'item_remarks'  => $request->item_remarks[$item->id] ?? $item->item_remarks,
                    ]);
                }

                if ($item->fresh()->qty_returned < $item->qty_sent) {
                    $allReturned = false;
                }
            }

            $pass->update([
                'status'             => $allReturned ? 'RETURNED' : 'PARTIALLY_RETURNED',
                'actual_return_date' => $allReturned ? now()->toDateString() : $pass->actual_return_date,
            ]);

            DB::commit();

            return redirect()->route('gatepass.show', $pass->id)
                ->with('success', 'Return updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error processing return: ' . $e->getMessage());
        }
    }

    // ── Cancel ─────────────────────────────────────────────────────────────────

    public function cancel($id)
    {
        $pass = StoreGatePass::findOrFail($id);

        if ($pass->status === 'RETURNED') {
            return back()->with('error', 'Cannot cancel a fully returned gate pass.');
        }

        $pass->update(['status' => 'CANCELLED']);

        return back()->with('success', "Gate Pass {$pass->pass_no} has been cancelled.");
    }
}
