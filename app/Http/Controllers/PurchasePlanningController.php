<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchasePlanningRequest;
use App\Models\PurchasePlanning;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Traits\AttachTrait;

class PurchasePlanningController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('purchase_planning.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function show(PurchasePlanning $purchasePlanning)
    {
        $purchaseRequests = $purchasePlanning->purchaseRequests()->paginate(15, ['*'], 'purchase_requests_page');

        // dd($purchasePlanning->purchaseRequests->sum('total_amount'));
        return view('purchase_planning.show', compact('purchasePlanning', 'purchaseRequests'));
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchasePlanning $purchasePlanning)
    {
        $purchasePlanning->delete();

        return redirect()->route('purchasePlannings.index')->withStatus('The purchase planning was deleted!');
    }

    public function attachPurchaseRequestForm(PurchasePlanning $purchasePlanning)
    {
        $purchaseRequests = PurchaseRequest::all('id', 'name');

        if ($purchaseRequests->isEmpty()) return redirect()->route('purchaseRequests.create')->withStatus('Create a Purchase Request first!');
        
        return view('purchase_planning.attach_purchase_request.create', compact('purchasePlanning', 'purchaseRequests'));
    }

    public function attachPurchaseRequestStore(Request $request, PurchasePlanning $purchasePlanning)
    {
        $purchasePlanning->purchaseRequests()->attach($request['purchase_request']);

        $purchasePlanning->total_amount = $purchasePlanning->purchaseRequests->sum('total_amount');
        $purchasePlanning->save();

        return redirect()->route(($request->submit === 'Add' ? 'purchasePlannings.show' : 'purchasePlannings.attachPurchaseRequestForm'), compact('purchasePlanning'))->withStatus('Purchase Request was attached to the Purchase Planning!');
    }

    public function detachPurchaseRequest(PurchasePlanning $purchasePlanning, PurchaseRequest $purchaseRequest)
    {
        $purchasePlanning->purchaseRequests()->detach($purchaseRequest->id);

        $purchasePlanning->total_amount = $purchasePlanning->purchaseRequests->sum('total_amount');
        $purchasePlanning->save();

        return redirect()->route('purchasePlannings.show', compact('purchasePlanning'))
            ->withStatus('Purchase Request was detached to the Purchase Planning!');
    }
}
