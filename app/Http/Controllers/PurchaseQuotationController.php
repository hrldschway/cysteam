<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Models\Item;
use App\Models\PurchaseQuotation;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use PDF;

class PurchaseQuotationController extends Controller
{
    public function index()
    {
        return view('purchase-quotations.index');
    }

    public function create()
    {
        return view('purchase-quotations.create');
    }

    public function edit(PurchaseQuotation $purchaseQuotation)
    {
        if ($hasPurchaseQuotationItems = $purchaseQuotation->purchaseQuotationItems()->exists()) {
            return redirect()->back()
                ->withError('Unable to update a purchase quotation with items. Please delete the items or create a new purchase quotation.');
        }
        return view('purchase-quotations.edit', compact('purchaseQuotation'));
    }

    public function show(PurchaseQuotation $purchaseQuotation)
    {
        return view('purchase-quotations.show', compact('purchaseQuotation'));
    }

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::select('id', 'name as text')
            ->where('is_principal', true);
        if ($request->search) {
            $suppliers = $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $suppliers = $suppliers->paginate(5);
        return response()->json([
            'results' => $suppliers->items(),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function items(Request $request, PurchaseQuotation $purchaseQuotation, Supplier $supplier)
    {
        $purchaseQuotationItemIds = $purchaseQuotation->purchaseQuotationItems()->pluck('item_id');
        $supplierItemIds = $supplier->supplierItems()->select('item_id')
            ->whereNotIn('item_id', $purchaseQuotationItemIds)->pluck('item_id');
        $items = DB::table('items')->select('id', 'name as text')
            ->whereIn('id', $supplierItemIds);
        if ($request->search) {
            $items = $items->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $items = $items->orderBy('name')->paginate(5);
        return response()->json([
            'results' => $items->items(),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function sizes(Request $request, Item $item)
    {
        $sizeIds = DB::table('item_size')->select('size_id')->where('item_id', $item->id)->pluck('size_id');
        $sizes = DB::table('sizes')->select('id', 'name as text')->whereIn('id', $sizeIds);
        if ($request->search) {
            $sizes = $sizes->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $sizes = $sizes->orderBy('name')->paginate(5);
        $results = $sizes->items();
        if ($request->page <= 1) {
            $results = collect($sizes->items())->prepend(['id' => 0, 'text' => 'Piece', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $results,
            'hasMorePages' => $sizes->hasMorePages()
        ]);
    }

    public function print(PurchaseQuotation $purchaseQuotation)
    {
        $purchaseQuotationItems = $purchaseQuotation->purchaseQuotationItems()
            ->with('item:id,name')->with('size:id,name')
            ->whereHas('item', function ($query) {
                $query->orderBy('name');
            })->get();

        $companyLogo = getCompanyDetail(CompanyDetailType::LOGO);
        $companyAddress = getCompanyDetail(CompanyDetailType::ADDRESS);
        $companyProvince = getCompanyDetail(CompanyDetailType::PROVINCE);
        $companyPhone = getCompanyDetail(CompanyDetailType::MOBILE_NO);
        $companyEmail = getCompanyDetail(CompanyDetailType::EMAIL);
        $supplierName = $purchaseQuotation->supplier()->select('name')
            ->pluck('name')->first();
        $approvedByName = getCompanyDetail(CompanyDetailType::PURCHASE_QUOTATION_APPROVED_BY);
        $approverPosition = getCompanyDetail(CompanyDetailType::PURCHASE_QUOTATION_APPROVER_POSITION);

        $pdf = PDF::loadView('purchase-quotations.pdf.index', compact(
            'purchaseQuotationItems',
            'supplierName',
            'companyLogo',
            'companyAddress',
            'companyProvince',
            'companyPhone',
            'companyEmail',
            'approvedByName',
            'approverPosition'
        ));

        return $pdf->stream('purchase_quotation_' . $purchaseQuotation->id . '_'
            . Str::snake(Carbon::today()->format('F j, Y')) . '.pdf');
    }
}
