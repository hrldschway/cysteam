<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\SupplierResource;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bookings = Booking::orderBy('created_at', 'desc')->paginate(15);

        $totalCompleted = Booking::where('is_done', true)->count();

        $totalInprogress = Booking::where('is_done', false)->count();

        return view('booking.index', compact('bookings', 'totalCompleted', 'totalInprogress'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all('id', 'personnel_name', 'extension_name', 'company');

        return view('booking.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BookingRequest $request)
    {
        $booking = new Booking($request->validated());

        $booking->save();

        return redirect()->route('bookings.show', $booking->id)->withStatus('Booking was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function show(Booking $booking)
    {
        $bookingItems = $booking->bookingItems()->paginate(15);
        
        return view('booking.show', compact('booking', 'bookingItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        $customers = Customer::all('id', 'personnel_name', 'extension_name', 'company');

        return view('booking.edit', compact('booking', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function update(BookingRequest $request, Booking $booking)
    {
        $booking->fill($request->validated())->save();

        return redirect()->route('bookings.show', $booking->id)->withStatus('Booking was updated!');
    }

    public function destroy(Booking $booking)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->withStatus('The booking was deleted.');
    }

    public function booking(Booking $booking) 
    {
        return view('booking.booking_comparison', compact('booking'));
    }

    public function bookingReport(Booking $booking, BookingItem $bookingItem)
    {
        return view('booking.booking_report', compact('booking', 'bookingItem'));
    }

    public function checkout(Booking $booking)
    {
        return view('booking.checkout', compact('booking'));
    }

    public function customers(Request $request)
    {
        $customers = Customer::select('id')
            ->when(env('DISTRIBUTOR_POS'), function($query) use($request) {
                $query->selectRaw("CONCAT(
                        IFNULL(company, ''), 
                        IF(extension_name IS NULL, '', 
                        CONCAT(' (', extension_name , ')')))
                        as text")
                    ->where('extension_name', 'LIKE', '%' . $request->search . '%');
            })
            ->when(!env('DISTRIBUTOR_POS'), function($query) use($request) {
                $query->selectRaw("CONCAT(
                        IFNULL(company, ''), 
                        IF(personnel_name IS NULL, '', 
                        CONCAT(' (', personnel_name , ')')))
                        as text")
                    ->where('personnel_name', 'LIKE', '%' . $request->search . '%');
            })
            ->orWhere('company', 'LIKE', '%' . $request->search . '%')
            ->orderBy('company')
            ->simplePaginate(5);

        return response()->json(['results' => CustomerResource::collection($customers), 
            'hasMorePages' => $customers->hasMorePages()]);
    }

    public function suppliers(Request $request, Booking $booking)
    {
        $bookingItems = $booking->bookingItems->pluck('item_id');
        
        $suppliers = Supplier::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->simplePaginate(5);

        if($booking->trucking) {
            $itemIds = $booking->trucking->truckingItems
                ->pluck('item_id')->diff($bookingItems);
            $items = Item::whereIn('id', $itemIds)->get();
            $supplierIds = collect();
            foreach($items as $item) {
                $supplierItems = $item->supplierItems->pluck('supplier_id');
                foreach($supplierItems as $supplierItem) {
                    $supplierIds->push($supplierItem);
                }
            }

            $suppliers = Supplier::select('id', 'name as text')
                ->whereIn('id', $supplierIds->unique())
                ->where('name', 'LIKE', '%' . $request->search . '%')
                ->orderBy('name')->simplePaginate(5);
        }

        return response()->json(['results' => SupplierResource::collection($suppliers), 
            'hasMorePages' => $suppliers->hasMorePages()]);
    }

    public function categories(Request $request, Booking $booking)
    {
        $supplier = Supplier::find($request->selectedSupplier);
        
        if($booking->trucking) {
            $categoryIds = collect();
            $truckingItems = $booking->trucking->truckingItems()->pluck('item_id');
            if($supplier) {
                foreach($supplier->supplierItems as $supplierItem) {
                    if($truckingItems->contains($supplierItem->item_id)) {
                        $categoryIds->push($supplierItem->item->category_id);
                    }
                }
            } else {
                foreach($truckingItems as $truckingItem) {
                    $currentItem = Item::find($truckingItem);
                    $categoryIds->push($currentItem->category_id);
                }
            }
            $categories = Category::select('id', 'name as text')
                ->whereIn('id', $categoryIds->unique())
                ->where('name', 'LIKE', '%' . $request->search . '%')
                ->orderBy('name')->simplePaginate(5);
        } else {
            if($supplier) {
                $categoryIds = collect();
                foreach($supplier->supplierItems as $supplierItem) {
                    $categoryIds->push($supplierItem->item->category_id);
                }
                $categories = Category::select('id', 'name as text')
                    ->whereIn('id', $categoryIds->unique())
                    ->orderBy('name')->simplePaginate(5);
            } else {
                $categories = Category::select('id', 'name as text')
                    ->orderBy('name')->simplePaginate(5);
            }
        }

        return response()->json(['results' => CategoryResource::collection($categories), 
            'hasMorePages' => $categories->hasMorePages()]);
    }

    public function items(Request $request, Booking $booking)
    {
        $bookingItems = $booking->bookingItems->pluck('item_id');
        $supplier = Supplier::find($request->selectedSupplier);
        $category = Category::find($request->selectedCategory);

        if($booking->trucking) {
            $itemIds = $booking->trucking->truckingItems
                ->pluck('item_id')
                ->diff($bookingItems);
            if($supplier && !$category) {
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereIn('id', $itemIds)
                    ->whereHas('supplierItems', function($query) use($supplier) {
                        $query->where('supplier_id', $supplier->id);
                    })->orderBy('name')
                    ->simplePaginate(5);
            } elseif($category && !$supplier) {
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereIn('id', $itemIds)
                    ->where('category_id', $category->id)
                    ->simplePaginate(5);
            } elseif($category && $supplier) {
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereIn('id', $itemIds)
                    ->where('category_id', $category->id)
                    ->whereHas('supplierItems', function($query) 
                        use($supplier) { $query->where('supplier_id', 
                        $supplier->id); })
                    ->orderBy('name')
                    ->simplePaginate(5);
            } else {
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereIn('id', $itemIds)
                    ->orderBy('name')
                    ->simplePaginate(5);
            }
        } else {
            if($supplier && !$category) {
                $supplierItems = $supplier->supplierItems()
                    ->pluck('item_id')->diff($bookingItems);
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereIn('id', $supplierItems)
                    ->orderBy('name')
                    ->simplePaginate(5);
            } elseif($category && !$supplier) {
                $items = $category->items()
                    ->select('id', 'name as text')
                    ->whereNotIn('id', $bookingItems)
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->orderBy('name')
                    ->simplePaginate(5);
            } elseif($supplier && $category) {
                $supplierItemIds = $supplier->supplierItems()
                    ->whereHas('item', function($query) use($category) { 
                        $query->where('category_id', $category->id); 
                    })->pluck('item_id');
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereNotIn('id', $bookingItems)
                    ->whereIn('id', $supplierItemIds)
                    ->orderBy('name')
                    ->simplePaginate(5);
            } else {
                $items = Item::select('id', 'name as text')
                    ->withCount('inventories')
                    ->having('inventories_count', '>', 0)
                    ->whereNotIn('id', $bookingItems)
                    ->whereHas('inventories')
                    ->orderBy('name')
                    ->simplePaginate(5);
            }
        }

        return response()->json(['results' => ItemResource::collection($items), 
            'hasMorePages' => $items->hasMorePages()]);
    }
}
