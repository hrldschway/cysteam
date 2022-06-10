<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Enums\VatType;
use App\Exports\SupplierItemsExport;
use App\Exports\SuppliersExport;
use App\Http\Requests\SupplierDiscountRequest;
use App\Imports\SuppliersImport;
use App\Http\Requests\SupplierRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\SupplierDiscount;
use App\Models\User;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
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
        $suppliers = Supplier::all();

        $totalSuppliers = $suppliers->count();

        return $suppliers->isEmpty() ? view('supplier.empty') : view('supplier.index', compact ('totalSuppliers')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        $vatTypes = VatType::getValues();

        return view('supplier.create', compact('modes', 'paymentTerms', 'vatTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierRequest $request)
    {
        $supplier = new Supplier($request->validated());

        $supplier->save();

        if($request->from) {
            $appendedRequest = '';
            if ($request->truckingId) {
                $appendedRequest .=  '&truckingId=' . $request->truckingId;
            } elseif ($request->employeeId) {
                $appendedRequest .=  '&employeeId=' . $request->employeeId;
            }
            return redirect($request->from . '?supplierId='. $supplier->id . $appendedRequest)->with(['status' => 'Supplier was added!']);
        };

        return redirect()->route('suppliers.index')->withStatus('Supplier was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Supplier $supplier)
    {
        $supplierItems = $supplier->supplierItems($request->get('searchSupplierItem'))->paginate(15);

        $supplierItems->appends(['searchSupplierItem' => $request->get('searchSupplierItem')]);

        $supplierDiscounts = $supplier->supplierDiscounts()->get()->paginate(15);

        return view('supplier.show', compact('supplier', 'supplierItems', 'supplierDiscounts'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        $vatTypes = VatType::getValues();

        return view('supplier.edit', compact('supplier', 'modes', 'paymentTerms', 'vatTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\SupplierRequest  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->fill($request->validated())->save();

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Supplier was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->withStatus('Supplier was deleted!');
    }

    /**
     * Show the form for attaching purchase order.
     *
     * @param  \App\Models\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderForm(Request $request, Supplier $supplier)
    {
        $purchaseOrders = PurchaseOrder::all('id', 'name');

        return view('supplier.purchase_order', compact('supplier', 'purchaseOrders'));
    }

    /**
     * Store the attached purchase order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderStore(Request $request, Supplier $supplier)
    {
        $this->attach($request, $supplier, 'PurchaseOrder', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'suppliers.show' : 'suppliers.attachPurchaseOrderForm'), compact('supplier'))->withStatus('Purchase order was attached to the supplier!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function detachPurchaseOrder(Supplier $supplier, PurchaseOrder $purchaseOrder)
    {
        $this->detach($supplier, $purchaseOrder);

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Purchase order was detached to the supplier!');
    }

    /**
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export() {
        return new SuppliersExport();
    }

    /**
     * Show the form for importing items.
     *
     * @return void
     */
    public function importForm() {
        return view('supplier.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request) {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new SuppliersImport)->import($request->file('file'));

        return redirect()->route('suppliers.index')->withStatus('Suppliers was imported!');
    }

    public function attachUserForm(Supplier $supplier)
    {
        $users = User::whereDoesntHave('supplier')->orderBy('email')->get()->except(1);

        return view('supplier.attach.user', compact('supplier', 'users'));
    }

    public function attachUserStore(Request $request, Supplier $supplier)
    {
        $supplier->user_id = $request->user_id;
        $supplier->save();

        return redirect()->route('suppliers.show', $supplier->id)->withStatus('User was attached!');
    }

    public function detachUser(Supplier $supplier)
    {
        $supplier->user_id = null;
        $supplier->save();
        
        return redirect()->route('suppliers.show', $supplier->id)->withStatus('User was detached!');
    }

    public function items(Request $request)
    {

        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        $items = $items->orderBy('name')->simplePaginate(5);
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function exportSupplierItem(Supplier $supplier)
    {
        return new SupplierItemsExport($supplier);
    }
}
