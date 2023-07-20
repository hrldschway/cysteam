<?php

namespace App\Http\Controllers;

use App\Enums\CollectionTransactionType;
use App\Enums\DocumentType;
use App\Http\Requests\AdjustmentRequestRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Item;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\File;
use App\Traits\AdjustmentRequestable;
use App\Traits\AdjustmentRequestItemable;
use App\Traits\CollectionTrait;
use App\Traits\GeneralInventorable;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdjustmentRequestController extends Controller
{
    use GeneralInventorable, WalletTrait, AdjustmentRequestable, AdjustmentRequestItemable, CollectionTrait;

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Adjustment $adjustment)
    {
        $documentTypes = DocumentType::getValues();

        return view('adjustment_request.create', compact('adjustment', 'documentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdjustmentRequestRequest $request, Adjustment $adjustment)
    {
        $adjustmentRequest = new AdjustmentRequest($request->validated());
        $adjustmentRequest->save();

        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id])->withStatus('Adjustment request was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequestItems = $adjustmentRequest->adjustmentRequestItems()
            ->with('item.item')->latest()->paginate();

        $adjustmentRequestItems->appends(['search' => $request->get('search')]);

        return view('adjustment_request.show', compact('adjustment', 'adjustmentRequest', 'adjustmentRequestItems'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        foreach ($adjustmentRequest->adjustmentRequestItems as $adjustmentRequestItem) {
            $adjustmentRequestItem->sizes()->detach();

            $adjustmentRequestItem->delete();
        }

        $adjustmentRequest->delete();

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request was deleted!');
    }

    public function completeAdjustmentRequest(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $this->generateTransactionItemAdjustmentRequest($adjustmentRequest);

        if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
            $transactionType = CollectionTransactionType::CREDIT_ADJUSTMENT();
        } elseif ($adjustmentRequest->document_type == DocumentType::DEBIT) {
            $transactionType = CollectionTransactionType::DEBIT_ADJUSTMENT();
        }

        $this->collectionTransaction($adjustmentRequest, $adjustment->partner, $transactionType, $adjustmentRequest->amount);

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request completed.');
    }

    public function receipt(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        if (!$receipt = $adjustmentRequest->receipt) {
            return redirect()->back()->withStatus('The adjustment request don\'t have a receipt yet.');
        }

        $receiptLogo = File::select('url')
            ->where('file_type', CompanyDetail::class)
            ->pluck('url')
            ->first();

        $subquery = DB::table('receipt_items')
            ->select(
                DB::raw('
                    @cumulative_count := @cumulative_count + CEIL(CHAR_LENGTH(name) / 60) 
                    AS cumulative_count
                ')
            )
            ->crossJoin(DB::raw('(SELECT @cumulative_count := 0) AS init'))
            ->join('items', 'items.id', 'receipt_items.item_id')
            ->where('receipt_items.receipt_id', $receipt->id);

        $totalReceiptItemsCount = (float) DB::table(
            DB::raw("({$subquery->toSql()}) as subquery")
        )
            ->mergeBindings($subquery)
            ->orderByDesc('cumulative_count')
            ->pluck('cumulative_count')
            ->first();

        $perPageChargeReceipt = object_get($request, 'perPageChargeReceipt', 19);
        $quotient = ceil($totalReceiptItemsCount / $perPageChargeReceipt);
        $range = range(1, $quotient);
        $receiptItemPages = collect($range);
        $receiptItemPages->all();

        $cart = $receipt->cart;

        return view('reports.details.receipt_detail', compact(
            'cart',
            'perPageChargeReceipt',
            'receipt',
            'receiptItemPages',
            'receiptLogo'
        ));
    }

    public function getItems(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $remainingTransactionItems = $this->getAvailableTransactionItems($adjustment, $adjustmentRequest);

        $items = collect();

        $items = Item::select('items.id as id')
            ->selectRaw("CONCAT(
                IFNULL(items.name, ''),
                IF(brands.name IS NULL, '',
                CONCAT(' (', brands.name , ')')))
                as text")
            ->leftJoin('brands', 'brands.id', '=', 'items.brand_id')
            ->whereIn('items.id', $remainingTransactionItems)
            ->where(function ($query) use ($request) {
                $query->where('items.name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');
            })->orderBy('items.name')
            ->simplePaginate(5);

        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function transactionItemIsAvailable(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $isAvailable = $this->checkTransactionItemAvailability($adjustment, $adjustmentRequest, $request->selected_item);
        return response()->json($isAvailable);
    }
}
