<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Enums\ItemType;
use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Enums\VatType;
use App\Exports\SupplierItemsExport;
use App\Exports\SuppliersExport;
use App\Http\Requests\SupplierRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Imports\SuppliersImport;
use App\Models\ChartOfAccount;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return $suppliers->isEmpty() ? view('supplier.empty') : view('supplier.index', compact('totalSuppliers'));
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

        if ($request->from) {
            $appendedRequest = '';
            if ($request->truckingId) {
                $appendedRequest .= '&truckingId=' . $request->truckingId;
            } elseif ($request->employeeId) {
                $appendedRequest .= '&employeeId=' . $request->employeeId;
            }
            return redirect($request->from . '?supplierId=' . $supplier->id . $appendedRequest)->with(['status' => 'Supplier was added!']);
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
    public function export()
    {
        return new SuppliersExport();
    }

    /**
     * Show the form for importing items.
     *
     * @return void
     */
    public function importForm()
    {
        return view('supplier.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new SuppliersImport)->import($request->file('file'));

        return redirect()->route('suppliers.index')->withStatus('Suppliers was imported!');
    }

    public function users(Request $request)
    {
        $users = DB::table('users')
            ->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')
            ->simplePaginate(5);

        return response()->json([
            'results' => $users->items(),
            'hasMorePages' => $users->hasMorePages()
        ]);
    }

    public function items(Request $request)
    {
        $query = DB::table('items')
            ->where('items.item_type', ItemType::GOODS)
            ->where('items.name', 'LIKE', '%' . $request->search . '%')
            ->whereNull('items.deleted_at');

        $query->leftJoin('brands', 'items.brand_id', '=', 'brands.id')
            ->select('items.id')
            ->selectRaw('CONCAT(items.name, IFNULL(CONCAT(" (", brands.name, ")"), "")) as text')
            ->orderBy('items.name')
            ->simplePaginate(5);

        if ($request->search) {
            $query->where('items.name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');
        }

        $query = $query->orderBy('items.name')->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function exportSupplierItem(Supplier $supplier)
    {
        return new SupplierItemsExport($supplier);
    }

    public function itemsInventoryActivities(Request $request, Supplier $supplier)
    {
        return view('supplier.items_inventory_activities', compact('supplier', 'request'));
    }

    public function itemsInventoryActivitiesData(Request $request, Supplier $supplier)
    {
        $startAt = $request->startAt;
        $endAt = $request->endAt;

        $results = DB::select("
        SELECT
            items.id as item_id,
            items.name,
            items.price,
            supplier_items.price as cost,
            items.reorder_point,
            (
                SELECT sum(inventories.quantity)
                FROM inventories
                WHERE inventories.quantity > 0 AND inventories.item_id = items.id
                GROUP BY inventories.item_id
            ) AS stocks,
            (
                SELECT sum(cart_items.quantity) 
                FROM cart_items 
                WHERE cart_items.item_id = items.id AND date(cart_items.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY cart_items.item_id
            ) AS sold,
            (
                SELECT count(1) 
                FROM not_served_items 
                WHERE not_served_items.item_id = items.id AND date(not_served_items.not_served_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY not_served_items.item_id
            ) AS not_served,
            (
                SELECT sum(cart_items.quantity) 
                FROM cart_items 
                WHERE cart_items.item_id = items.id AND date(cart_items.receipt_date) BETWEEN DATE_SUB(NOW(), INTERVAL 1 WEEK) AND NOW()
                GROUP BY cart_items.item_id
            ) AS sold_last_1_week,
            (
                SELECT sum(cart_items.quantity) 
                FROM cart_items 
                WHERE cart_items.item_id = items.id AND date(cart_items.receipt_date) BETWEEN DATE_SUB(NOW(), INTERVAL 2 WEEK) AND NOW()
                GROUP BY cart_items.item_id
            ) AS sold_last_two_weeks,
            (
                SELECT sum(cart_items.quantity) 
                FROM cart_items 
                WHERE cart_items.item_id = items.id AND date(cart_items.receipt_date) BETWEEN DATE_SUB(NOW(), INTERVAL 3 WEEK) AND NOW()
                GROUP BY cart_items.item_id
            ) AS sold_last_three_weeks,
            (
                SELECT sum(cart_items.quantity) 
                FROM cart_items 
                WHERE cart_items.item_id = items.id AND date(cart_items.receipt_date) BETWEEN DATE_SUB(NOW(), INTERVAL 4 WEEK) AND NOW()
                GROUP BY cart_items.item_id
            ) AS sold_last_four_weeks,
            (
                SELECT sum(bad_order_items.quantity) 
                FROM bad_order_items 
                WHERE bad_order_items.item_id = items.id AND date(bad_order_items.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY bad_order_items.item_id
            ) AS bad_orders,
            (
                SELECT sum(expired_inventories.quantity) 
                FROM expired_inventories 
                WHERE expired_inventories.item_id = items.id AND date(expired_inventories.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY expired_inventories.item_id
            ) AS expired_stocks,
            (
                SELECT sum(inventory_adjustments.quantity) 
                FROM inventory_adjustments 
                WHERE inventory_adjustments.item_id = items.id AND date(inventory_adjustments.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY inventory_adjustments.item_id
            ) AS inventory_adjustments,
            (
                SELECT count(1) 
                FROM inventory_count_discrepancies 
                WHERE inventory_count_discrepancies.item_id = items.id AND date(inventory_count_discrepancies.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY inventory_count_discrepancies.item_id
            ) AS inventory_count_discrepancies,
            (
                SELECT sum(floating_inventories.quantity) 
                FROM floating_inventories 
                WHERE floating_inventories.item_id = items.id AND date(floating_inventories.created_at) BETWEEN '$startAt' AND '$endAt'
                GROUP BY floating_inventories.item_id
            ) AS floating_inventories,
            (
                SELECT CONCAT(purchase_order_items.quantity, '|', purchase_order_items.purchase_order_id, '|', date(purchase_order_items.created_at))
                FROM purchase_order_items 
                WHERE purchase_order_items.item_id = items.id ORDER BY purchase_order_items.id DESC LIMIT 1
            ) AS last_purchase,
            (
                SELECT CONCAT(purchase_order_items.quantity, '|', purchase_order_items.purchase_order_id, '|', date(purchase_order_items.created_at))
                FROM purchase_order_items 
                WHERE purchase_order_items.item_id = items.id ORDER BY purchase_order_items.id DESC LIMIT 1,1
            ) AS second_to_last_purchase        
        FROM supplier_items
        INNER JOIN items ON items.id = supplier_items.item_id
        WHERE supplier_items.supplier_id = ?
        ", [$supplier->id]);

        return response()->json([
            "data" => $results
        ]);
    }

    public function chartOfAccounts(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::where('is_archived', 0)
            ->whereNotNull('parent_id')->where('account_type', AccountType::LIABILITIES);
    
        $chartOfAccounts->select('id')
            ->selectRaw('name as text');
    
        if ($request->search) {
            $chartOfAccounts->where('name', 'LIKE', '%' . $request->search . '%');
        }
    
        $chartOfAccounts = $chartOfAccounts->paginate(5);
    
        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }
}
