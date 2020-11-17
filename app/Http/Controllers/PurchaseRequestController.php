<?php

namespace App\Http\Controllers;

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

class PurchaseRequestController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'all')
    {
        // Convert the state to state value to be compared in PuchaseRequestState enum value.
        $state = ucwords(str_replace('-', ' ', $state));
        
        // Get all purchase request states.
        $purchaseRequestStates = PurchaseRequestState::getValues();

        // Check if state is in $purchaseRequestState array.
        if(!in_array($state, array_merge(['All'], $purchaseRequestStates))) {
            return abort(404);
        }

        // Get all purchase requests.
        $purchaseRequests = PurchaseRequest::purchaseRequests($state, $request->get('searchPurchaseRequest'))
                                ->orderByDesc('created_at')->paginate(15);

        // Append searchPurchaseRequest from $request response.
        $purchaseRequests->appends(['state' => $state, 'searchPurchaseRequest' => $request->get('searchPurchaseRequest')]);

        return view('purchase_requests.index', compact('purchaseRequests', 'state'));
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
        // Instantiate the PurchaseRequest model with the validated data.
        $purchaseRequest = new PurchaseRequest($request->validated());

        //Set the state to 'In Progress'
        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');

        // Save the purchase order to the database.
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
        // Get the related purchase order items.
        $purchaseRequestItems = $purchaseRequest->purchaseRequestItems($request->get('searchPurchaseRequestItem'))->paginate(15, ['*'], 'purchaseRequestItemPage');

        // Append the search query for purchase order item.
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
        // Fill the purchase request with the validated data then save to the database.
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
        // Delete the purchase request to the database.
        $purchaseRequest->delete();

        return redirect()->route('purchaseRequests.index')->withStatus('Purchase request was deleted!');
    }

    /**
     * Change the state of purchase request to 'Approved'.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function approve(PurchaseRequest $purchaseRequest)
    {
        // Set the state to 'APPROVED'.
        $purchaseRequest->state = PurchaseRequestState::getValue('APPROVED');

        // Save the purchase request to database.
        $purchaseRequest->save();

        // Group the purchase request item by supplier.
        $itemsBySupplier = $purchaseRequest->purchaseRequestItems->groupBy('supplier_id');

        foreach($itemsBySupplier as $itemBySupplier) {

            $purchaseOrder = new PurchaseOrder($purchaseRequest->toArray());

            $purchaseOrder->state = PurchaseOrderState::getValue('SEND_TO_SUPPLIER');

            $purchaseOrder->supplier_id = $itemBySupplier->first()->supplier_id;

            $purchaseOrder->purchase_request_id = $purchaseRequest->id;

            $purchaseOrder->save();

            foreach($itemBySupplier as $purchaseRequestItem) {

                $purchaseOrderItem = new PurchaseOrderItem($purchaseRequestItem->toArray());

                $purchaseOrderItem->state = PurchaseOrderItemState::getValue('IN_PROGRESS');

                $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;

                $purchaseOrderItem->save();
            }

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
        // Set the state to review.
        $purchaseRequest->state = PurchaseRequestState::getValue('REVIEW');

        // Save the updated purchaseRequest to the database.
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
        // Set the state to rejected.
        $purchaseRequest->state = PurchaseRequestState::getValue('REJECTED');

        // Save the updated purchaseRequest to the database.
        $purchaseRequest->save();

        $purchaseRequest->comments()->create([
            'comment' => $request->get('comment'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request was rejected!');
    }
}
