<div wire:poll="refresh">
    {{-- <div class="row"> --}}
    @livewire('bookings.booking-information', ['bookingId' => $booking->id])
    {{-- <div class="col-md-3">
    <div class="card card-custom gutter-b shadow-sm">
        <div class="card-header border-0">
            <h3 class="card-title font-weight-bolder text-dark">
                <i class="flaticon2-file-1 text-primary mr-2"></i>Booking Information
            </h3>
        </div>
        <div class="card-body pt-2">
            <!-- Customer Info -->
            <div class="d-flex align-items-center mb-6">
                <div class="symbol symbol-45 symbol-circle mr-4">
                    <div class="symbol-label bg-light-primary">
                        <span class="font-weight-boldest text-primary font-size-lg">
                            {{ strtoupper(substr(object_get($booking->customer, 'name', 'C'), 0, 1)) }}
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1 line-height-md">
                    <div class="font-weight-bolder text-dark">{{ object_get($booking->customer, 'name', 'N/A') }}</div>
                    <div class="text-muted font-size-sm">
                        Booking #{{ $booking->id }} • {{ $booking->booking_module ?? 'Booking' }}
                    </div>
                    <div class="text-muted font-size-xs">
                        <i class="flaticon2-calendar-4 mr-1"></i>Created: {{ $booking->created_at ? $booking->created_at->format('M d, Y - h:i:s A') : 'N/A' }}
                    </div>
                </div>
            </div>

            <!-- VAT Type Display -->
            <div class="bg-light-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} rounded p-4 mb-6">
                <div class="d-flex align-items-center">
                    <div class="symbol symbol-35 symbol-circle symbol-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} mr-3">
                        <span class="symbol-label">
                            <i class="flaticon2-{{ $booking->vat_type == 'vat_sale' ? 'percentage' : ($booking->vat_type == 'zero_rated' ? 'cancel' : 'shield') }} text-white font-size-h6"></i>
                        </span>
                    </div>
                    <div>
                        <div class="font-weight-bolder text-dark font-size-sm">VAT Type</div>
                        <div class="text-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} font-weight-bold">
                            @if($booking->vat_type == 'vat_sale')
                                VAT Sale (12%)
                            @elseif($booking->vat_type == 'zero_rated')
                                Zero Rated (0%)
                            @else
                                VAT Exempt
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    @livewire('pos.salesman-list', ['modelId' => $booking->id, 'modelName' => class_basename($booking)], key('salesman-list-' . auth()->user()->id))
</div>

<div class="col-md-3">
    @livewire('booking.booking-cart', ['bookingId' => $booking->id], key('booking-cart-' . auth()->user()->id))
</div>

<div class="col-md-3">
    @livewire('booking.booking-shipping-method', ['bookingId' => $booking->id])
</div> --}}

{{-- <!-- Sidebar Section -->
<div class="col-lg-4 col-md-5">
    <!-- Booking Information Card -->
    <div class="card card-custom gutter-b shadow-sm">
        <div class="card-header border-0">
            <h3 class="card-title font-weight-bolder text-dark">
                <i class="flaticon2-file-1 text-primary mr-2"></i>Booking Information
            </h3>
        </div>
        <div class="card-body pt-2">
            <!-- Customer Info -->
            <div class="d-flex align-items-center mb-6">
                <div class="symbol symbol-45 symbol-circle mr-4">
                    <div class="symbol-label bg-light-primary">
                        <span class="font-weight-boldest text-primary font-size-lg">
                            {{ strtoupper(substr(object_get($booking->customer, 'name', 'C'), 0, 1)) }}
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1 line-height-md">
                    <div class="font-weight-bolder text-dark">{{ object_get($booking->customer, 'name', 'N/A') }}</div>
                    <div class="text-muted font-size-sm">
                        Booking #{{ $booking->id }} • {{ $booking->booking_module ?? 'Booking' }}
                    </div>
                    <div class="text-muted font-size-xs">
                        <i class="flaticon2-calendar-4 mr-1"></i>Created: {{ $booking->created_at ? $booking->created_at->format('M d, Y - h:i:s A') : 'N/A' }}
                    </div>
                </div>
            </div>

            <!-- VAT Type Display -->
            <div class="bg-light-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} rounded p-4 mb-6">
                <div class="d-flex align-items-center">
                    <div class="symbol symbol-35 symbol-circle symbol-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} mr-3">
                        <span class="symbol-label">
                            <i class="flaticon2-{{ $booking->vat_type == 'vat_sale' ? 'percentage' : ($booking->vat_type == 'zero_rated' ? 'cancel' : 'shield') }} text-white font-size-h6"></i>
                        </span>
                    </div>
                    <div>
                        <div class="font-weight-bolder text-dark font-size-sm">VAT Type</div>
                        <div class="text-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} font-weight-bold">
                            @if($booking->vat_type == 'vat_sale')
                                VAT Sale (12%)
                            @elseif($booking->vat_type == 'zero_rated')
                                Zero Rated (0%)
                            @else
                                VAT Exempt
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Salesman Selection -->
    <div class="mb-4">
        @livewire('pos.salesman-list', ['modelId' => $booking->id, 'modelName' => class_basename($booking)], key('salesman-list-' . auth()->user()->id))
    </div>

    <!-- Booking Cart -->
    <div class="mb-4">
        @livewire('booking.booking-cart', ['bookingId' => $booking->id], key('booking-cart-' . auth()->user()->id))
    </div>

    <!-- Shipping Method -->
    <div>
        @livewire('booking.booking-shipping-method', ['bookingId' => $booking->id])
    </div>
</div> --}}

    <!-- Main Content Section -->
    <div class="row">
        <div class="col-md-12 col-md-7" id="cart">
            <!-- Order Summary Card -->
            <div class="card card-custom gutter-b shadow-sm">
                <div class="card-header border-0 py-5">
                    <div class="card-title align-items-start flex-column">
                        <h3 class="card-label font-weight-bolder text-dark">
                            <i class="flaticon2-shopping-cart text-primary mr-2"></i>Order Summary
                        </h3>
                        <span class="text-muted font-weight-bold font-size-sm mt-1">
                            {{ count($booking->bookingItems) }} item{{ count($booking->bookingItems) != 1 ? 's' : '' }} in your order
                        </span>
                    </div>
                    <div class="card-toolbar">
                        <span class="label label-light-success label-inline label-pill mr-2">
                            <i class="la la-check-double text-success mr-1"></i>
                            APPROVED
                        </span>
                    </div>
                </div>
                <!-- Items List -->
                <div class="card-body pt-0">
                    <!-- Items Header -->
                    <div class="bg-light-primary rounded-lg p-4 mb-4">
                        <div class="row align-items-center">
                            <div class="col-3">
                                <span class="font-weight-bold text-primary">Item Details</span>
                            </div>
                            <div class="col-1 text-center">
                                <span class="font-weight-bold text-primary">Qty</span>
                            </div>
                            <div class="col-2 text-center">
                                <span class="font-weight-bold text-primary">Unit Price</span>
                            </div>
                            <div class="col-2 text-center">
                                <span class="font-weight-bold text-primary">Total</span>
                            </div>
                            <div class="col-2 text-center">
                                <span class="font-weight-bold text-primary">Discount</span>
                            </div>
                            <div class="col-2 text-center">
                                <span class="font-weight-bold text-primary">Disc Price</span>
                            </div>
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="mb-6">
                        @foreach ($booking->bookingItems as $bookingItem)
                            <div class="border border-light rounded-lg p-4 mb-3 hover-elevate-up">
                                <div class="row align-items-center">
                                    <!-- Item Info -->
                                    <div class="col-3">
                                        <div>
                                            <a href="{{ route('items.show', $bookingItem->item->id) }}" 
                                            class="text-dark text-hover-primary font-weight-bold font-size-sm d-block"
                                            title="{{ $bookingItem->item->name }}">
                                                {{ $bookingItem->item->name }}
                                            </a>
                                            @if($bookingItem->item->brand)
                                                <div class="text-muted font-size-xs mt-1 text-truncate" 
                                                    style="max-width: 100%;" 
                                                    title="{{ object_get($bookingItem->item->brand, 'name', null) }}">
                                                    <i class="flaticon2-tag mr-1"></i>{{ object_get($bookingItem->item->brand, 'name', null) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Quantity & UOM -->
                                    <div class="col-1 text-center">
                                        <div class="d-flex align-items-center font-weight-bolder text-dark font-size-sm">
                                            @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                                <div class="mr-2">{{ $servedQuantitySize->pivot_total }}</div>
                                            @endforeach
                                            @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                                <div class="text-muted">{{ $servedQuantitySize->unit_of_measurement }}</div>
                                            @endforeach
                                        </div>
                                        <div class="d-flex align-items-center font-weight-bolder text-dark font-size-sm">
                                            @if ($bookingItem->served_quantity_piece)
                                                <div class="mr-2">{{ $bookingItem->served_quantity_piece }}</div>
                                            @endif
                                            @if ($bookingItem->served_quantity_piece)
                                                <div class="text-muted">{{ App\Enums\UnitOfMeasurement::PIECE() }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Unit Price (Original Price) -->
                                    <div class="col-2 text-center">
                                        <div class="font-weight-bolder text-dark font-size-sm">
                                            @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                                <div class="mb-1">@money($bookingItem->taxed_price_with_markup * $servedQuantitySize->quantity ?? 0, 'PHP')</div>
                                            @endforeach
                                            @if ($bookingItem->served_quantity_piece)
                                                <div class="mb-1">@money($bookingItem->taxed_price_with_markup ?? 0, 'PHP')</div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Total Price (Without Discount - Original Total) -->
                                    <div class="col-2 text-center">
                                        <div class="font-weight-bolder text-dark font-size-sm">
                                            @php
                                                $originalItemTotal = 0;
                                                foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize) {
                                                    $originalItemTotal += $bookingItem->taxed_price_with_markup * $servedQuantitySize->total_quantity;
                                                }
                                                if ($bookingItem->served_quantity_piece) {
                                                    $originalItemTotal += $bookingItem->taxed_price_with_markup * $bookingItem->served_quantity_piece;
                                                }
                                            @endphp
                                            @money($originalItemTotal, 'PHP')
                                        </div>
                                        @if($bookingItem->discount > 0)
                                            <div class="text-muted font-size-xs mt-1">
                                                <small>Before discount</small>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Discount Information -->
                                    <div class="col-2 text-center">
                                        @if($bookingItem->discount > 0)
                                            <span class="label label-light-warning label-inline font-weight-bold font-size-xs mb-1 d-block">
                                                @if ($bookingItem->is_discount_percentage)
                                                    -{{ floatval($bookingItem->discount) }}%
                                                @else
                                                    -@money($bookingItem->discount, 'PHP')
                                                @endif
                                            </span>
                                            @php
                                                $totalDiscountAmount = 0;
                                                foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize) {
                                                    if ($bookingItem->is_discount_percentage) {
                                                        $totalDiscountAmount += ($bookingItem->taxed_price_with_markup * $servedQuantitySize->total_quantity) * ($bookingItem->discount / 100);
                                                    } else {
                                                        $totalDiscountAmount += $bookingItem->discount * $servedQuantitySize->total_quantity;
                                                    }
                                                }
                                                if ($bookingItem->served_quantity_piece) {
                                                    if ($bookingItem->is_discount_percentage) {
                                                        $totalDiscountAmount += ($bookingItem->taxed_price_with_markup * $bookingItem->served_quantity_piece) * ($bookingItem->discount / 100);
                                                    } else {
                                                        $totalDiscountAmount += $bookingItem->discount * $bookingItem->served_quantity_piece;
                                                    }
                                                }
                                            @endphp
                                            <div class="font-weight-bold text-warning font-size-sm">
                                                -@money($totalDiscountAmount, 'PHP')
                                            </div>
                                        @else
                                            <span class="text-muted font-size-sm">-</span>
                                        @endif
                                    </div>

                                    <!-- Discounted Price (Final Price) -->
                                    <div class="col-2 text-center">
                                        <div class="font-weight-bolder text-success font-size-sm">
                                            @php
                                                $discountedItemTotal = 0;
                                                foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize) {
                                                    $discountedItemTotal += $bookingItem->price_with_discount * $servedQuantitySize->total_quantity;
                                                }
                                                if ($bookingItem->served_quantity_piece) {
                                                    $discountedItemTotal += $bookingItem->price_with_discount * $bookingItem->served_quantity_piece;
                                                }
                                            @endphp
                                            @money($discountedItemTotal, 'PHP')
                                        </div>
                                        <div class="text-muted font-size-xs mt-1">
                                            <small>Final price</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <!-- Sales Discount (segmented design with quick-select for percentage) -->
                    <div class="mb-6">
                        @if (!$booking->cart)
                            <div class="card mb-4 p-3">
                                <label class="font-weight-bold">Discount Type</label>

                                <div class="d-flex mb-3">
                                    <button type="button" wire:click="$set('isSalesDiscountPercentage', false)"
                                            class="btn btn-outline-secondary mr-2 w-50 {{ !$isSalesDiscountPercentage ? 'selected border-primary bg-primary text-white' : '' }}">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="h6 mb-0">₱</span>
                                            <small>Fixed Amount</small>
                                        </div>
                                    </button>
                                    <button type="button" wire:click="$set('isSalesDiscountPercentage', true)"
                                            class="btn btn-outline-secondary w-50 {{ $isSalesDiscountPercentage ? 'selected border-primary bg-primary text-white' : '' }}">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="h6 mb-0">%</span>
                                            <small>Percentage</small>
                                        </div>
                                    </button>
                                </div>

                                @if($isSalesDiscountPercentage)
                                    <div class="mb-3">
                                        <label class="font-weight-bold">Quick Select Percentage</label>
                                        <div class="row">
                                            @foreach([5,10,15,20,25,30] as $p)
                                                <div class="col-4 mb-2">
                                                    <button type="button" wire:click="selectQuickPercent({{ $p }})"
                                                            class="btn btn-block {{ floatval($salesDiscount) == $p ? 'btn-primary text-white' : 'btn-outline-secondary' }}">
                                                        {{ $p }}%
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <label class="font-weight-bold">Discount Percentage</label>
                                        <div class="input-group">
                            <input wire:model.debounce.300ms="salesDiscount" type="number" step="0.01" min="0"
                                class="form-control no-spinner" placeholder="0"
                                onfocus="this.select(); this.onwheel = function(e){ e.preventDefault(); };" onblur="this.onwheel = null;">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                        @error('salesDiscount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                @else
                                    <div>
                                        <label class="font-weight-bold">Discount Amount</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">₱</span>
                                            </div>
                            <input wire:model.debounce.300ms="salesDiscount" type="number" step="0.01" min="0"
                                class="form-control text-right no-spinner" placeholder="0.00"
                                onfocus="this.select(); this.onwheel = function(e){ e.preventDefault(); };" onblur="this.onwheel = null;">
                                        </div>
                                        @error('salesDiscount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                @endif

                                <div class="mt-3 d-flex justify-content-end">
                                    <button wire:click.prevent="clearSalesDiscount" class="btn btn-outline-secondary mr-2">Clear</button>
                                    <button wire:click.prevent="applySalesDiscount" class="btn btn-primary">Apply Discount</button>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light-info mb-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Applied Sales Discount:</strong>
                                    <div class="text-warning font-weight-bolder">-@money($booking->sales_discount_amount ?? 0, 'PHP')</div>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $booking->is_sales_discount_percentage ? $booking->sales_discount . '%' : 'Fixed' }}</small>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Order Calculation Summary -->
                    <div class="bg-light rounded-lg p-6">
                        <h4 class="font-weight-bolder text-dark mb-6">
                            <i class="flaticon2-calculator text-primary mr-2"></i>Order Summary
                        </h4>

                        <!-- Calculation Breakdown -->
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-6">
                                <!-- Gross Amount -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="font-weight-bold text-muted">Gross Amount:</span>
                                    <span class="font-weight-bolder text-dark font-size-lg">@money($booking->gross_amount ?? 0, 'PHP')</span>
                                </div>

                                <!-- Item Discount -->
                                @if($booking->item_discount_amount > 0)
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="font-weight-bold text-muted">Item Discount:</span>
                                    <span class="font-weight-bolder text-warning">-@money($booking->item_discount_amount ?? 0, 'PHP')</span>
                                </div>
                                @endif

                                <!-- Sales Discount -->
                                @if($booking->sales_discount_amount > 0)
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="font-weight-bold text-muted">
                                        Sales Discount
                                        @if ($booking->customer->pricing && $booking->customer->pricing->is_percentage)
                                            ({{ $booking->sales_discount }}%):
                                        @else
                                            (Fixed):
                                        @endif
                                    </span>
                                    <span class="font-weight-bolder text-warning">-@money($booking->sales_discount_amount ?? 0, 'PHP')</span>
                                </div>
                                @endif

                                <!-- Subtotal after discounts -->
                                <div class="d-flex justify-content-between align-items-center mb-4 py-2 border-top">
                                    <span class="font-weight-bolder text-dark">Total:</span>
                                    <span class="font-weight-bolder text-dark font-size-lg">@money($booking->total_payment ?? 0, 'PHP')</span>
                                </div>
                            </div>

                            <!-- Right Column - VAT Breakdown -->
                            <div class="col-6">
                                <div class="bg-light-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} rounded p-4">
                                    <h6 class="font-weight-bolder text-dark mb-4">
                                        <i class="flaticon2-file-1 mr-2"></i>VAT Breakdown
                                    </h6>

                                    <!-- VAT Type Display -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="font-weight-bold text-muted">VAT Type:</span>
                                        <span class="label label-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} label-inline font-weight-bold">
                                            @if($booking->vat_type == 'vat_sale')
                                                VAT Sale (12%)
                                            @elseif($booking->vat_type == 'zero_rated')
                                                Zero Rated (0%)
                                            @else
                                                VAT Exempt
                                            @endif
                                        </span>
                                    </div>

                                    <!-- Sales Amount (Dynamic Label) -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="font-weight-bold text-muted">
                                            @if($booking->vat_type == 'vat_sale')
                                                VAT Sales:
                                            @elseif($booking->vat_type == 'zero_rated')
                                                Zero-Rated Sales:
                                            @else
                                                VAT Exempt Sales:
                                            @endif
                                        </span>
                                        <span class="font-weight-bolder text-dark">
                                            @if($booking->vat_type == 'vat_sale')
                                                @money($booking->vatable_sales ?? 0, 'PHP')
                                            @else
                                                @money($booking->served_quantity_total_payment ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    </div>

                                    <!-- VAT Amount -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="font-weight-bold text-muted">VAT Amount (12%):</span>
                                        <span class="font-weight-bolder text-{{ ($booking->vat_type == 'vat_sale' && $booking->vat_amount > 0) ? 'primary' : 'muted' }}">
                                            @if($booking->vat_type == 'vat_sale')
                                                @money($booking->vat_amount ?? 0, 'PHP')
                                            @else
                                                @money(0, 'PHP')
                                            @endif
                                        </span>
                                    </div>

                                    @if($booking->vat_type != 'vat_sale')
                                        <div class="alert alert-light-{{ $booking->vat_type == 'zero_rated' ? 'info' : 'warning' }} mt-3 mb-0">
                                            <div class="d-flex align-items-center">
                                                <i class="flaticon2-information text-{{ $booking->vat_type == 'zero_rated' ? 'info' : 'warning' }} mr-2"></i>
                                                <span class="font-weight-bold font-size-sm">
                                                    @if($booking->vat_type == 'zero_rated')
                                                        This transaction is zero-rated for VAT purposes.
                                                    @else
                                                        This transaction is exempt from VAT.
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Final Total -->
                        <div class="separator separator-dashed my-6"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="font-weight-bolder text-dark mb-0">
                                <i class="flaticon2-graph-1 text-success mr-2"></i>Total Amount:
                            </h3>
                            <h2 class="font-weight-boldest text-success mb-0">
                                @money($booking->sales_discount_price ?? 0, 'PHP')
                            </h2>
                        </div>
                    </div>

                    @if (!$booking->cart)
                        <!-- Payment Method Section -->
                        <div class="bg-white rounded-lg shadow-sm p-6 mt-6">
                            <div class="separator separator-dashed mb-6"></div>
                            <h5 class="font-weight-bolder text-dark mb-6">
                                <i class="flaticon2-credit-card text-primary mr-2"></i>Payment Method
                            </h5>

                            <!-- Payment Options -->
                            <div class="row mb-6">
                                @foreach ($cartPaymentTypes as $cartPaymentType)
                                    @php
                                        $isSelected = ($transactionType ?? '') == $cartPaymentType;
                                        $isDisabled = $cartPaymentType == App\Enums\CartPaymentType::CREDIT && $isCreditLimitReached;
                                        
                                        if($cartPaymentType == App\Enums\CartPaymentType::CASH) {
                                            $color = 'success';
                                            $icon = 'flaticon2-correct';
                                            $title = 'Cash Payment';
                                            $subtitle = 'Pay with cash or wallet balance';
                                        } elseif($cartPaymentType == App\Enums\CartPaymentType::CHEQUE) {
                                            $color = 'warning';
                                            $icon = 'flaticon2-file-1';
                                            $title = 'Cheque Payment';
                                            $subtitle = 'Pay with bank cheque';
                                        } else {
                                            $color = 'info';
                                            $icon = 'flaticon2-graph-1';
                                            $title = 'Credit Payment';
                                            $subtitle = 'Pay on credit terms';
                                        }
                                    @endphp
                                    
                                    <div class="col-lg-4">
                                        <label class="cursor-pointer w-100">
                                            <input wire:model="transactionType" type="radio" name="transactionType" 
                                                value="{{ $cartPaymentType }}" class="d-none" 
                                                {{ $isDisabled ? 'disabled' : '' }}>
                                            
                                            <div class="card border border-hover-{{ $color }} h-100 
                                                        {{ $isSelected ? 'border-'.$color.' bg-light-'.$color : '' }} 
                                                        {{ $isDisabled ? 'opacity-50' : '' }}">
                                                <div class="card-body p-5 text-center">
                                                    <div class="symbol symbol-60 symbol-circle mx-auto mb-4">
                                                        <div class="symbol-label bg-light-{{ $color }}">
                                                            <i class="{{ $icon }} text-{{ $color }} font-size-h2"></i>
                                                        </div>
                                                    </div>
                                                    <h6 class="font-weight-bolder text-dark mb-2">{{ $title }}</h6>
                                                    <p class="text-muted font-size-sm mb-3">{{ $subtitle }}</p>
                                                    
                                                    @if($isDisabled)
                                                        <span class="label label-danger label-inline">Limit Reached</span>
                                                    @elseif($isSelected)
                                                        <span class="label label-{{ $color }} label-inline">Selected</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Payment Form Fields -->
                            @if($transactionType)
                                <div class="bg-light-primary rounded-lg p-5">
                                    <!-- Cheque Payment Fields -->
                                    @if ($transactionType == App\Enums\CartPaymentType::CHEQUE)
                                        <h6 class="font-weight-bolder text-dark mb-4">
                                            <i class="flaticon2-file-1 text-warning mr-2"></i>Cheque Details
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Bank Name</label>
                                                    <input wire:model.debounce.800ms="bank" name="bank" type="text"
                                                        class="form-control @error('bank') is-invalid @enderror"
                                                        placeholder="Enter bank name">
                                                    @error('bank')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Cheque Number</label>
                                                    <input wire:model.debounce.800ms="cheque" name="cheque" type="text"
                                                        class="form-control @error('cheque') is-invalid @enderror"
                                                        placeholder="Enter cheque number">
                                                    @error('cheque')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Cheque Amount</label>
                                                    <input wire:model.debounce.800ms="cash" name="cash" type="text"
                                                        class="form-control @error('cash') is-invalid @enderror"
                                                        placeholder="Enter cheque amount">
                                                    @error('cash')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Cash Payment Fields -->
                                    @if ($transactionType == App\Enums\CartPaymentType::CASH)
                                        <h6 class="font-weight-bolder text-dark mb-4">
                                            <i class="flaticon2-correct text-success mr-2"></i>Cash Payment Details
                                        </h6>
                                        
                                        <!-- Wallet Section -->
                                        @if ($booking->customer->wallet && $booking->customer->wallet->balance > 0)
                                            <div class="alert alert-light-success mb-4">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="font-weight-bolder text-success mb-1">Use Wallet Balance</h6>
                                                        <p class="text-muted mb-0">Available: @money($booking->customer->wallet->balance, 'PHP')</p>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="switch switch-success switch-sm mr-3">
                                                            <label>
                                                                <input wire:key="booking-checkout-{{ $booking->id }}-wallet-toggle"
                                                                    @if (!$isUseWallet) wire:click='$emit("openModal", "modal.wallet.use-wallet", {{ json_encode(["customerId" => $booking->customer->id]) }})' @endif
                                                                    type="checkbox" name="toggle" id="toggle"
                                                                    @if ($isUseWallet) checked @endif>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        @if ($isUseWallet)
                                                            <button wire:key="booking-checkout-{{ $booking->id }}-wallet"
                                                                    wire:click='$emit("openModal", "modal.wallet.use-wallet", {{ json_encode(["customerId" => $booking->customer->id, "walletTransactionIds" => $selectedWalletTransactions, "walletAmount" => $walletAmount]) }})'
                                                                    class="btn btn-sm btn-success btn-icon">
                                                                <i class="flaticon2-plus"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                @if ($isUseWallet)
                                                    <div class="separator separator-dashed my-4"></div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <strong>Wallet Amount Used: </strong>
                                                            <span class="text-success font-weight-bold">@money($walletAmount, 'PHP')</span>
                                                        </div>
                                                        <div class="col-6">
                                                            <strong>Remaining Amount: </strong>
                                                            <span class="text-primary font-weight-bold">@money($remainingAmount ?? 0, 'PHP')</span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        
                                        <!-- Cash Amount Input -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Cash Amount</label>
                                                    <input wire:model.debounce.800ms="cash" name="cash" type="text"
                                                        class="form-control font-weight-bold text-right @error('cash') is-invalid @enderror"
                                                        placeholder="Enter cash amount">
                                                    @error('cash')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Change</label>
                                                    <div class="form-control bg-light-success font-weight-bolder text-right">
                                                        @money($change ?? 0, 'PHP')
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Credit Payment Warning -->
                                    @if ($transactionType == App\Enums\CartPaymentType::CREDIT && $isCreditLimitReached)
                                        <div class="alert alert-danger">
                                            <div class="d-flex align-items-center">
                                                <i class="flaticon2-warning text-danger mr-3 font-size-lg"></i>
                                                <div>
                                                    <h6 class="font-weight-bolder text-danger mb-1">Credit Limit Reached</h6>
                                                    <p class="text-danger mb-0">The credit limit has been reached. You cannot use the credit option.</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="card-footer text-right">
                    @if (env('BOOKING_APPROVAL'))
                        @if (!$booking->cart && $booking->bookingItems()->exists() && $booking->checkout_status == App\Enums\CheckoutStateType::APPROVED)
                            <button wire:click="confirmCheckout" class="btn btn-success px-8 mr-8" wire:loading.attr="disabled"
                                @if ($isCreditLimitReached) disabled @endif>
                                <span wire:loading wire:target="confirmCheckout">
                                    <i class="spinner-border spinner-border-sm mr-2"></i>
                                    Checking Out...
                                </span>
                                <span wire:loading.remove wire:target="confirmCheckout">
                                    Check Out
                                </span>
                            </button>
                        @endif
                    @else
                        @if (!$booking->cart && $booking->bookingItems()->exists())
                            <button wire:click="confirmCheckout" class="btn btn-success px-8 mr-8" wire:loading.attr="disabled"
                                @if ($isCreditLimitReached) disabled @endif>
                                <span wire:loading wire:target="confirmCheckout">
                                    <i class="spinner-border spinner-border-sm mr-2"></i>
                                    Checking Out...
                                </span>
                                <span wire:loading.remove wire:target="confirmCheckout">
                                    Check Out
                                </span>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* CHECKBOX TOGGLE SWITCH */
    /* @apply rules for documentation, these do not work as inline style */
    .toggle-checkbox:checked {
        @apply: right-0 border-green-400;
        right: 0;
        border-color: #68D391;
    }

    .toggle-checkbox:checked+.toggle-label {
        @apply: bg-green-400;
        background-color: #68D391;
    }
</style>

@push('scripts')
    <script>
        $(document).ready(function() {
            $("#toggle").change(function() {
                if (this.checked) {
                    @this.set('isUseWallet', true);
                } else {
                    @this.set('isUseWallet', false);
                    @this.set('walletAmount', 0);
                    @this.set('remainingAmount', '{{ $booking->sales_discount_price }}');
                    @this.set('selectedWalletTransactions', []);
                }
            });
        });
    </script>
@endpush

<style>
    /* Discount segmented selected state to match primary look */
    .selected {
        background-color: #3f51b5 !important; /* primary-like */
        color: #fff !important;
        border-color: #3f51b5 !important;
    }
</style>

<style>
    /* Remove number input spinner arrows for inputs with .no-spinner (more robust) */
    input.no-spinner::-webkit-outer-spin-button,
    input.no-spinner::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        appearance: none !important;
        margin: 0 !important;
    }

    input.no-spinner[type=number] {
        -moz-appearance: textfield !important;
        appearance: textfield !important;
    }

    /* Generic safeguard for browsers that respect appearance */
    input.no-spinner {
        -webkit-appearance: none !important;
        -moz-appearance: textfield !important;
        appearance: none !important;
    }
</style>
