<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Enums\GeneralInventoryType;
use App\Http\Requests\AdjustmentRequestRequest;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Traits\GeneralInventorable;
use App\Traits\WalletTrait;
use App\Enums\WalletTransactionType;

class AdjustmentRequestController extends Controller
{
    use GeneralInventorable, WalletTrait;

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
                                    ->orderByDesc('created_at')->paginate();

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
}
