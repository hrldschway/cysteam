<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Enums\GeneralInventoryType;
use App\Enums\WalletTransactionType;
use App\Http\Requests\AdjustmentRequestRequest;
use App\Http\Resources\ItemResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\Inventory;
use App\Models\PurchaseOrderItem;
use App\Traits\AdjustmentRequestItemable;
use App\Traits\GeneralInventorable;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;

class AdjustmentRequestController extends Controller
{
    use GeneralInventorable, WalletTrait, AdjustmentRequestItemable;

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
        $adjustmentRequest->delete();

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request was deleted!');
    }

    public function completeAdjustmentRequest(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequest->is_done = 1;
        $adjustmentRequest->save();

        if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
            foreach ($adjustmentRequest->adjustmentRequestItems as $adjustmentRequestItem) {
                if ($adjustmentRequestItem->is_returned == 1 && $adjustmentRequestItem->adjustment_state != 'Adjustment Price') {
                    $inventory = Inventory::where('item_id', $adjustmentRequestItem->item->id)->latest()->first();
                    $newInventory = new Inventory($inventory->getOriginal());
                    $newInventory->quantity = $adjustmentRequestItem->quantity;
                    $newInventory->save();
        
                    $this->generateGeneralInventory($adjustmentRequestItem, GeneralInventoryType::DEBIT, $adjustmentRequestItem->quantity);
                }

                /**
                 * Wallet
                 * Add the difference to customer Wallet
                 */
                if ($adjustmentRequestItem->adjustmentRequest->document_type ==  DocumentType::CREDIT()) {
                    $this->transaction($adjustmentRequestItem, 
                        $adjustmentRequestItem->adjustmentRequest->adjustment->partner, 
                        WalletTransactionType::FUND(), 
                        $adjustmentRequestItem->amount_difference);
                }
            }
        }

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request completed.');
    }

    public function getItems(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $remainingTransactionItems = $this->getAvailableTransactionItems($adjustment, $adjustmentRequest, $request->adjustment_state);

        $items = collect();

        $items = Item::select('items.id as id')
            ->selectRaw("CONCAT(
                IFNULL(items.name, ''), 
                IF(brands.name IS NULL, '', 
                CONCAT(' (', brands.name , ')')))
                as text")
            ->join('brands', 'brands.id', '=', 'items.brand_id')
            ->whereIn('items.id', $remainingTransactionItems)
            ->where(function($query) use($request) {
                $query->where('items.name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');
            })->orderBy('items.name')
            ->simplePaginate(5);

        return response()->json([
            'results' => ItemResource::collection($items), 
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function transactionItemIsAvailable(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest) {
        $isAvailable = $this->checkTransactionItemAvailability($adjustment, $adjustmentRequest, $request->adjustment_state, $request->selected_item);
        return response()->json($isAvailable);
    }
}
