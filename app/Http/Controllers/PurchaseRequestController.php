<?php

namespace App\Http\Controllers;

use App\Enums\ChartOfAccountModule;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseRequestDateRange;
use Illuminate\Support\Facades\DB;
use App\Enums\PurchaseRequestState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Http\Requests\PurchaseRequestRequest;
use App\Models\ChartOfAccount;
use App\Models\PurchasePlanning;
use App\Traits\AttachTrait;
use App\Traits\DiscountTrait;
use App\Traits\PayableTransactionTrait;
use App\Traits\PurchaseRequestable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseRequestController extends Controller
{
    use AttachTrait, DiscountTrait, PurchaseRequestable, PayableTransactionTrait;

    public function index()
    {
        $purchaseRequests = PurchaseRequest::all();

        $numberOfGenerating = PurchaseRequest::where('state', PurchaseRequestState::GENERATING())->count();

        $numberOfGenerated = PurchaseRequest::where('state', PurchaseRequestState::GENERATED())->count();

        $numberOfReview = PurchaseRequest::where('state', PurchaseRequestState::REVIEW())->count();

        $numberOfInProgress = PurchaseRequest::where('state', PurchaseRequestState::IN_PROGRESS())->count();

        $numberOfRejected = PurchaseRequest::where('state', PurchaseRequestState::REJECTED())->count();

        return $purchaseRequests->isEmpty() ? view('purchase_requests.empty') : view('purchase_requests.index', compact('numberOfGenerating', 'numberOfGenerated', 'numberOfReview', 'numberOfInProgress', 'numberOfRejected'));
    }

    public function create()
    {
        $purchasePlannings = PurchasePlanning::where('to_at', '>=', Carbon::today())->get();
        $suppliers = Supplier::where('is_principal', true)->get();

        return view('purchase_requests.create', compact('purchasePlannings', 'suppliers'));
    }

    public function createFromRange($dateRange = null)
    {
        $dateRange = Str::title(Str::replace('-', ' ', $dateRange));

        if (!in_array($dateRange, PurchaseRequestDateRange::getValues())) {
            return redirect()->route('purchaseRequests.index')->with('error', 'Provide a valid date range.');
        }

        $purchaseRequest = new PurchaseRequest();
        $purchaseRequest->name = 'From ' . $dateRange . ' ' . date('F j, Y');
        $purchaseRequest->description = 'Purchase Request from ' . $dateRange . ' ' . date('F j, Y');
        $purchaseRequest->state = PurchaseRequestState::GENERATING;
        $purchaseRequest->date_range = $dateRange;
        $purchaseRequest->user_id = auth()->user() ? auth()->user()->id : null;
        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.index')->with('status', 'The purchase request requested has been created.');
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
        $purchaseRequest->user_id = object_get(auth()->user(), 'id');
        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');
        $purchaseRequest->name = 'PR';
        $purchaseRequest->save();
        $purchaseRequest->name = 'PR' . '-' . str_pad($purchaseRequest->id, 6, '0', STR_PAD_LEFT);
        $purchaseRequest->save();

        if ($request->purchase_planning_id) {
            $purchasePlanning = PurchasePlanning::find($request->purchase_planning_id);
            $purchasePlanning->purchaseRequests()->attach($purchaseRequest);
        }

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
        $purchasePlannings = PurchasePlanning::where('to_at', '>=', Carbon::today())->get();

        return view('purchase_requests.edit', compact('purchaseRequest', 'purchasePlannings'));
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
        if ($purchaseRequest->purchasePlannings->isNotEmpty()) {
            $planning = $purchaseRequest->purchasePlannings()->first();

            $purchaseRequest->purchasePlannings()->detach($planning);
        }

        $purchaseRequest->fill($request->validated())->save();

        if ($request->purchase_planning_id) {
            $purchasePlanning = PurchasePlanning::find($request->purchase_planning_id);

            $purchasePlanning->purchaseRequests()->attach($purchaseRequest);
        }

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

        foreach ($itemsBySupplier as $itemBySupplier) {
            $chartOfAccount = ChartOfAccount::where('module', ChartOfAccountModule::PURCHASE_ORDER)->first();

            $purchaseOrder = new PurchaseOrder($purchaseRequest->toArray());

            $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

            $purchaseOrder->supplier_id = $itemBySupplier->first()->supplier_id;

            $purchaseOrder->purchase_request_id = $purchaseRequest->id;

            $purchaseOrder->purchase_order_no = env('COMPANY_ABBREVIATION') . '-' . str_pad($purchaseRequest->id, 6, '0', STR_PAD_LEFT);

            $supplier = Supplier::find($itemBySupplier->first()->supplier_id);

            $purchaseOrder->terms = $supplier->terms;

            $purchaseOrder->due_date_at = $this->getSupplierDueDate($supplier);

            if ($chartOfAccount) {
                $purchaseOrder->chart_of_account_id = $chartOfAccount->id;
            }

            $purchaseOrder->save();

            foreach ($itemBySupplier as $purchaseRequestItem) {

                $purchaseOrderItem = new PurchaseOrderItem($purchaseRequestItem->toArray());

                $purchaseOrderItem->original_quantity = $purchaseRequestItem->quantity;

                $purchaseOrderItem->state = PurchaseOrderItemState::getValue('IN_PROGRESS');

                $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;

                $purchaseOrderItem->save();

                foreach ($purchaseRequestItem->sizes as $size) {
                    $purchaseOrderItem->sizes()->attach($size, ['total' => object_get($size->pivot, 'total', 1)]);
                }
            }

            $purchaseOrder->purchase_order_no = companyDetails('ABBREVIATION') . '-' . str_pad($purchaseOrder->id, 6, '0', STR_PAD_LEFT);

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

    public function calculateVolume(PurchaseRequest $purchaseRequest)
    {
        $totalVolume = 0;

        foreach ($purchaseRequest->purchaseRequestItems as $purchaseRequestItem) {
            $totalVolume += round($purchaseRequestItem->sizes()->sum(DB::raw('length * width * height * total')), 3);
        }

        $purchaseRequest->volume = $totalVolume;
        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'));
    }

    public function calculateWeight(PurchaseRequest $purchaseRequest)
    {
        $totalWeight = 0;

        foreach ($purchaseRequest->purchaseRequestItems as $purchaseRequestItem) {
            $totalWeight += round($purchaseRequestItem->sizes()->sum(DB::raw('weight * total')));
        }

        $purchaseRequest->weight = $totalWeight;
        $purchaseRequest->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'));
    }

    public function suppliers(Request $request)
	{
        $suppliers = Supplier::where('is_principal', true);

		$suppliers->select('id')->selectRaw('name as text');

		if ($request->search) {
			$suppliers->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$suppliers = $suppliers->paginate(5);

        $items = $suppliers->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $suppliers->hasMorePages(),
        ]);
	}
}
