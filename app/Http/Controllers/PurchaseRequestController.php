<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseRequestState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Traits\AttachTrait;
use App\Http\Requests\PurchaseRequestRequest;
use Illuminate\Http\Request;
use App\Traits\DiscountTrait;

class PurchaseRequestController extends Controller
{
    use AttachTrait, DiscountTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('purchase_requests.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('purchase_requests.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestRequest $request)
    {
        $purchaseRequest = new PurchaseRequest($request->validated());

        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');

        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.show', $purchaseRequest)->withStatus('Purchase request was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request   $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseRequest $purchaseRequest)
    {
        $purchaseRequestItems = $purchaseRequest->purchaseRequestItems($request->get('searchPurchaseRequestItem'))->paginate(15, ['*'], 'purchaseRequestItemPage');

        $purchaseRequestItems->appends(['searchPurchaseRequestItem' => $request->get('searchPurchaseRequestItem')]);

        return view('purchase_requests.show', compact('purchaseRequest', 'purchaseRequestItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseRequest $purchaseRequest)
    {
        return view('purchase_requests.edit', compact('purchaseRequest'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseRequestRequest $request, PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->fill($request->validated())->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus("Purchase request was updated!");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->delete();

        return redirect()->route('purchaseRequests.index', ['state' => 'All'])->withStatus('Purchase request was deleted!');
    }

    /**
     * Change the state of purchase request to 'Approved'.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function approve(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->state = PurchaseRequestState::getValue('APPROVED');

        $purchaseRequest->save();

        $companyAbbreviation = env('COMPANY_ABBREVIATION');

        $itemsBySupplier = $purchaseRequest->purchaseRequestItems->groupBy('supplier_id');
        
        foreach($itemsBySupplier as $itemBySupplier) {

            $purchaseOrder = new PurchaseOrder($purchaseRequest->toArray());

            $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

            $purchaseOrder->supplier_id = $itemBySupplier->first()->supplier_id;

            $purchaseOrder->purchase_request_id = $purchaseRequest->id;

            $purchaseOrder->purchase_order_no = env('COMPANY_ABBREVIATION') . '-' . str_pad($purchaseRequest->id, 6, '0', STR_PAD_LEFT);

            $purchaseOrder->terms = Supplier::find($itemBySupplier->first()->supplier_id)->terms;

            $purchaseOrder->save();

            $purchaseOrder->payable()->create([
                'account_type' => AccountType::EXPENSES()
            ]);

            foreach($itemBySupplier as $purchaseRequestItem) {

                $purchaseOrderItem = new PurchaseOrderItem($purchaseRequestItem->toArray());

                $purchaseOrderItem->original_quantity = $purchaseRequestItem->quantity;

                $purchaseOrderItem->state = PurchaseOrderItemState::getValue('IN_PROGRESS');

                $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;

                $purchaseOrderItem->save();

                foreach($purchaseRequestItem->sizes as $size) {
                    $purchaseOrderItem->sizes()->attach($size, ['total' => object_get($size->pivot, 'total', 1)]);
                }
            }
            
            $purchaseOrder->purchase_order_no = env('COMPANY_ABBREVIATION') . '-' . str_pad($purchaseOrder->id, 6, '0', STR_PAD_LEFT);

            $purchaseOrder->save();

            $this->calculatePurchaseDiscounts($purchaseOrder);
        }

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request was approved!');
    }

    /**
     * Change the state of purchase request to 'Review'.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function review(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->state = PurchaseRequestState::getValue('REVIEW');

        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request is ready for review!');
    }

    /**
     * Show the comment form before changing the state of purchase request to 'Rejected'.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function comment(PurchaseRequest $purchaseRequest)
    {
        return view('purchase_requests.comments', compact('purchaseRequest'));
    }

    /**
     * Change the state of purchase request to 'Rejected'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function reject(Request $request, PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->state = PurchaseRequestState::getValue('REJECTED');

        $purchaseRequest->save();

        $purchaseRequest->comments()->create([
            'comment' => $request->get('comment'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request was rejected!');
    }
}
