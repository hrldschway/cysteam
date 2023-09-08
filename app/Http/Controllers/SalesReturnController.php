<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemHistoryType;
use App\Enums\WalletTransactionType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ItemResourceCollection;
use App\Http\Resources\SupplierResource;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Supplier;
use App\Traits\GeneralInventorable;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReturnController extends Controller
{
    use WalletTrait, GeneralInventorable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('sales_return.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SalesReturn  $salesReturn
     * @return \Illuminate\Http\Response
     */
    public function show(SalesReturn $salesReturn)
    {
        $totalSalesreturnItems = $salesReturn->salesReturnItems()->count();

        return view('sales_return.show', compact('salesReturn', 'totalSalesreturnItems'));
    }

    public function suppliers(Request $request, SalesReturn $salesReturn)
    {
        $salesReturnItems = $salesReturn->salesReturnItems->pluck('item_id');

        $suppliers = Supplier::query();

        $suppliers->where('is_principal', true);

        $suppliers->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        $suppliers = $suppliers->orderBy('name')->simplePaginate(5);

        return response()->json([
            'results' => SupplierResource::collection($suppliers),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function categories(Request $request, SalesReturn $salesReturn)
    {
        $supplier = Supplier::find($request->selectedSupplier);

        $categories = Category::query();

        $categories->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        if ($supplier) {
            $categoryIds = collect();

            foreach ($supplier->supplierItems as $supplierItem) {
                $categoryIds->push($supplierItem->item->category_id);
            }

            $categories->whereIn('id', $categoryIds->unique());
        }

        $categories = $categories->orderBy('name')->simplePaginate(5);

        return response()->json([
            'results' => CategoryResource::collection($categories),
            'hasMorePages' => $categories->hasMorePages()
        ]);
    }

    public function items(Request $request, SalesReturn $salesReturn)
    {
        $salesReturnItems = $salesReturn->salesReturnItems->pluck('item_id')->toArray();
        $supplier = Supplier::find($request->selectedSupplier);
        $category = Category::find($request->selectedCategory);

        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        $items->whereNotIn('id', $salesReturnItems)
            ->when($supplier && !$category, function ($query) use ($supplier, $salesReturnItems) {
                $supplierItems = $supplier->supplierItems()
                    ->pluck('item_id')->diff($salesReturnItems);
                $query->whereIn('id', $supplierItems);
            })->when($category && !$supplier, function ($query) use ($category) {
                $query->where('category_id', $category->id);
            })->when($category && $supplier, function ($query) use ($category, $supplier) {
                $supplierItemIds = $supplier->supplierItems->pluck('item_id');
                $query->whereIn('id', $supplierItemIds)->where('category_id', $category->id);
            });

        $items = $items->orderBy('name')->simplePaginate(5);
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function submit(SalesReturn $salesReturn, SalesReturnItem $salesReturnItems)
    {
        try {
            DB::beginTransaction();
            foreach ($salesReturn->salesReturnItems as $salesReturnItem) {
                $inventory = new Inventory($salesReturnItem->getOriginal());
                $inventory->source_type = SalesReturnItem::class;
                $inventory->source_id = $salesReturnItem->id;
                $inventory->purchase_price = $salesReturnItem->cost;
                $inventory->purchase_date = $salesReturnItem->salesReturn->date_at;
                $inventory->save();

                $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());
            }

            $this->transaction($salesReturn, $salesReturn->customer, WalletTransactionType::FUND(), $salesReturn->total_amount);

            $salesReturn->is_submitted = true;
            $salesReturn->save();

            DB::commit();
            return redirect()->route('salesReturns.show', $salesReturn->id)->withStatus('Sales Return was submitted and Sales Return Item was recorded to Inventory!');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function salesReturnPrint(SalesReturn $salesReturn, SalesReturnItem $salesReturnItem)
    {
        return view('sales_return.print', compact('salesReturn', 'salesReturnItem'));
    }
}
