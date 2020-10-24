<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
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
    public function index(Request $request)
    {
        // Get all purchase requests.
        $purchaseRequests = PurchaseRequest::purchaseRequests($request->get('searchPurchaseRequest'))->paginate(15);

        // Set the pagination page name.
        $purchaseRequests->setPageName('purchaseRequestPage');

        // Append searchPurchaseRequest from $request response.
        $purchaseRequests->append(['searchPurchaseRequest' => $request->get('searchPurchaseRequest')]);

        return view('purchase_requests.index', compact('purchaseRequests'));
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

        // Save the purchase order to the database.
        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.index')->withStatus('Purchase requests was added!');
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
        // Get the purchase request states.
        $purchaseRequestStates = array_values(PurchaseRequestState::asArray());

        return view('purchase_requests.edit', compact('purchaseRequest', 'purchaseRequestStates'));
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

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus("Purchase request was moved to purchase order!");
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

        return redirect()->route('purchaseRequests.index')->withStatus('Purchase request was deleted!');
    }
}
