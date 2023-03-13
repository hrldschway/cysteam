<?php

namespace App\Http\Controllers;

use App\Enums\BookingModule;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\ItemResourceCollection;
use App\Http\Resources\SupplierResource;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Salesperson;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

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

        return $bookings->isEmpty() ? view('booking.empty') : view('booking.index', compact('bookings', 'totalCompleted', 'totalInprogress'));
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

        $totalBookingItems = $booking->bookingItems()->count();

        return view('booking.show', compact('booking', 'bookingItems', 'totalBookingItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking)
    {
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
        if ($booking->cart && $booking->booking_module == BookingModule::BOOKING) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }
        try {
            foreach ($booking->bookingItems as $bookingItem) {
                $bookingItem->sizes()->detach();
                $bookingItem->delete();
            }
            $booking->delete();
        } catch (Throwable $th) {
            info($th);
        }

        return redirect()->route('bookings.index')->withStatus('The booking was deleted.');
    }

    public function booking(Booking $booking)
    {
        return view('booking.booking_comparison', compact('booking'));
    }

    public function bookingCartComparison(Booking $booking)
    {
        return $booking->cart()->doesntExist()
            ? redirect()->route('bookings.show', $booking->id)
            ->withStatus('Checkout the Booking first before viewing the Booking comparison')
            : view('booking.booking-cart-comparison', compact('booking'));
    }

    public function bookingReport(Booking $booking, BookingItem $bookingItem)
    {
        $totalBookingItems = $booking->bookingItems()->count();

        return view('booking.booking_report', compact('booking', 'bookingItem', 'totalBookingItems'));
    }

    public function checkout(Booking $booking)
    {
        return view('booking.checkout', compact('booking'));
    }

    public function customers(Request $request)
    {
        $customers = Customer::select('id')
            ->when(env('DISTRIBUTOR_POS'), function ($query) use ($request) {
                $query->selectRaw("CONCAT(
                        IFNULL(company, ''),
                        IF(extension_name IS NULL, '',
                        CONCAT(' (', extension_name , ')')))
                        as text")
                    ->where('extension_name', 'LIKE', '%' . $request->search . '%');
            })
            ->when(!env('DISTRIBUTOR_POS'), function ($query) use ($request) {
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

        return response()->json([
            'results' => CustomerResource::collection($customers),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }

    public function salesmen(Request $request)
    {
        $salesmen = User::query();

        $salesmen->select('id')
        ->selectRaw('name as text');

        if ($request->search) {
            $salesmen->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $salesmen = $salesmen->paginate(5);

        return response()->json([
            'results' => $salesmen->items(),
            'hasMorePages' => $salesmen->hasMorePages()
        ]);
    }

    public function salespersons(Request $request)
    {
        $salespersons = DB::table('salespersons')
                  ->join('users', 'salespersons.user_id', '=', 'users.id')
                  ->selectRaw('salespersons.*, CONCAT(users.name) as text')
                  ->get();

        if ($request->search) {
            $salespersons->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            });
        }
        
        $salespersons = $salespersons->paginate(5);

        return response()->json([
            'results' => $salespersons->items(),
            'hasMorePages' => $salespersons->hasMorePages()
        ]);
    }

    public function suppliers(Request $request, Booking $booking)
    {
        $bookingItems = $booking->bookingItems->pluck('item_id');

        $suppliers = Supplier::query();

        $suppliers->where('is_principal', true);

        $suppliers->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        if ($booking->trucking) {
            $itemIds = $booking->trucking->truckingItems
                ->pluck('item_id')->diff($bookingItems);

            $items = Item::whereIn('id', $itemIds)->get();

            $supplierIds = collect();

            foreach ($items as $item) {
                $supplierItems = $item->supplierItems->pluck('supplier_id');
                foreach ($supplierItems as $supplierItem) {
                    $supplierIds->push($supplierItem);
                }
            }

            $suppliers->whereIn('id', $supplierIds->unique());
        }

        $suppliers = $suppliers->orderBy('name')->simplePaginate(5);

        return response()->json([
            'results' => SupplierResource::collection($suppliers),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function categories(Request $request, Booking $booking)
    {
        $supplier = Supplier::find($request->selectedSupplier);

        $categories = Category::query();

        $categories->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        if ($booking->trucking) {
            $categoryIds = collect();

            $truckingItems = $booking->trucking
                ->truckingItems()->pluck('item_id');

            if ($supplier) {
                foreach ($supplier->supplierItems as $supplierItem) {
                    if ($truckingItems->contains($supplierItem->item_id)) {
                        $categoryIds->push($supplierItem->item->category_id);
                    }
                }
            } else {
                foreach ($truckingItems as $truckingItem) {
                    $currentItem = Item::find($truckingItem);
                    $categoryIds->push($currentItem->category_id);
                }
            }

            $categories->whereIn('id', $categoryIds->unique());
        } else {
            if ($supplier) {
                $categoryIds = collect();

                foreach ($supplier->supplierItems as $supplierItem) {
                    $categoryIds->push($supplierItem->item->category_id);
                }

                $categories->whereIn('id', $categoryIds->unique());
            }
        }

        $categories = $categories->orderBy('name')->simplePaginate(5);

        return response()->json([
            'results' => CategoryResource::collection($categories),
            'hasMorePages' => $categories->hasMorePages()
        ]);
    }

    public function items(Request $request, Booking $booking)
    {
        $bookingItems = $booking->bookingItems->pluck('item_id')->toArray();
        $supplier = Supplier::find($request->selectedSupplier);
        $category = Category::find($request->selectedCategory);

        $availablePromoItems = Item::when($supplier && !$category, function ($query) use ($supplier) {
                $query->whereHas('supplierItems', function ($query) use ($supplier) {
                    $query->where('supplier_id', $supplier->id);
                });
            })->when($category && !$supplier, function ($query) use ($category) {
                $query->where('category_id', $category->id);
            })->when($category && $supplier, function ($query) use ($category, $supplier) {
                $query->whereHas('supplierItems', function ($query) use ($supplier) {
                    $query->where('supplier_id', $supplier->id);
                })->where('category_id', $category->id);
            })->pluck('id')->toArray();

        $notPromoItems = Item::when($supplier && !$category, function ($query) use ($supplier) {
                $query->whereHas('supplierItems', function ($query) use ($supplier) {
                    $query->where('supplier_id', $supplier->id);
                });
            })->when($category && !$supplier, function ($query) use ($category) {
                $query->where('category_id', $category->id);
            })->when($category && $supplier, function ($query) use ($category, $supplier) {
                $query->whereHas('supplierItems', function ($query) use ($supplier) {
                    $query->where('supplier_id', $supplier->id);
                })->where('category_id', $category->id);
            })->pluck('id')->toArray();

        $items = Item::select('items.id as id')
            ->selectRaw("CONCAT(
                IFNULL(items.name, ''),
                IF(brands.name IS NULL, '',
                CONCAT(' (', brands.name , ')')))
                as text")
            ->leftJoin('brands', 'brands.id', '=', 'items.brand_id')
            ->whereIn('items.id', array_merge($availablePromoItems, $notPromoItems));

        $items->where(function ($query) use ($request) {
            $query->where('items.name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');
        })->when($supplier && !$category, function ($query) use ($supplier) {
            $query->whereHas('supplierItems', function ($query) use ($supplier) {
                $query->where('supplier_id', $supplier->id);
            });
        })->when($category && !$supplier, function ($query) use ($category) {
            $query->where('category_id', $category->id);
        })->when($category && $supplier, function ($query) use ($category, $supplier) {
            $query->whereHas('supplierItems', function ($query) use ($supplier) {
                $query->where('supplier_id', $supplier->id);
            })->where('category_id', $category->id);
        });

        if ($booking->trucking) {
            $itemIds = $booking->trucking->truckingItems
                ->pluck('item_id')->diff($bookingItems);
            $items->whereIn('items.id', $itemIds);
        } else {
            $items->whereNotIn('items.id', $bookingItems);
        }

        $items = $items->orderBy('items.name')->simplePaginate(5);
        
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages(),
        ]);
    }

    public function itemVariants(Request $request)
    {
        $item = Item::find($request->item);
        $itemVariants = ItemVariant::query();
        if ($item) {
            $itemVariants->join('variants', 'variants.id', '=', 'item_variants.variant_id');
            $itemVariants->where('item_variants.item_id', $item->id);
            $itemVariants->select('item_variants.id as id', 'variants.name as text');
            if ($request->search) {
                $itemVariants->where('variants.name', 'LIKE', '%' . $request->search . '%');
            }
            $itemVariants = $itemVariants->paginate(5);
            return response()->json([
                'results' => $itemVariants->items(),
                'hasMorePages' => $itemVariants->hasMorePages()
            ]);
        } else {
            return response()->json(['results' => [], 'hasMorePages' => false]);
        }
    }

    public function quotationToBooking(Booking $booking)
    {
        $booking->booking_module = BookingModule::BOOKING;

        $booking->save();

        return redirect()->route('bookings.show', $booking->id)->withStatus('Quotation is converted to booking');
    }

    public function removeTrucking(Booking $booking)
    {
        $booking->trucking_id = null;
        $booking->save();

        return redirect()->back()->withStatus('Trucking was removed.');
    }
}
