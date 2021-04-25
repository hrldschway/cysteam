<div class="basket-wrapper" id="cart"><div class="card card-custom gutter-b">
    <div class="card-header pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2"> Cart </h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 30%">Item</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Unit of Measurement</th>
                        <th class="text-center">Unit Price</th>
                        <th class="text-center">Total Price</th>
                        @if(env('ITEM_DISCOUNT'))
                            <th class="text-center">Discount Rate</th>
                            <th class="text-center">Discounted Price</th>
                        @endif
                        <th class="text-right" style="width: 5%"></th>
                    </tr>
                </thead>
                <!--end::Cart Header-->
                <tbody>
                    @foreach($booking->bookingItems()->whereHas('item', function($query) { $query->orderBy('name'); })->get() as $bookingItem)
                        <tr class="item-wrapper" style="border-bottom: 0">
                            <td class="align-middle">
                                <div class="d-inline-flex flex-column">
                                    <a href="{{ route('items.show', $bookingItem->item->id) }}">
                                        {{ $bookingItem->item->name }}
                                    </a>
                                </div>
                                <span class="label label-sm label-light-gray label-inline text-truncate">
                                    {{ object_get($bookingItem->item->brand, 'name', null) }}
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                    <span class="form-control border-0 font-weight-bolder">
                                        {{ $servedQuantitySize->pivot_total }}
                                    </span>
                                @endforeach
                                @if($bookingItem->served_quantity_piece)
                                    <span class="form-control border-0 font-weight-bolder">
                                        {{ $bookingItem->served_quantity_piece }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                    <span class="form-control border-0 font-weight-bolder">
                                        {{ $servedQuantitySize->unit_of_measurement }}
                                    </span>
                                @endforeach
                                @if($bookingItem->served_quantity_piece)
                                    <span class="form-control border-0 font-weight-bolder">
                                        {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                    <span class="form-control border-0 font-weight-bolder">
                                        @money($bookingItem->price_with_tax
                                            * $servedQuantitySize->quantity ?? 0, 'PHP')
                                    </span>
                                @endforeach
                                @if($bookingItem->served_quantity_piece)
                                    <span class="form-control border-0 font-weight-bolder">
                                        @money($bookingItem->price_with_tax ?? 0, 'PHP')
                                    </span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                    <span class="form-control border-0 font-weight-bolder">
                                        @money($bookingItem->price_with_tax 
                                            * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                    </span>
                                @endforeach
                                @if($bookingItem->served_quantity_piece)
                                    <span class="form-control border-0 font-weight-bolder">
                                        @money($bookingItem->price_with_tax 
                                            * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                    </span>
                                @endif
                            </td>

                            @if(env('ITEM_DISCOUNT'))
                                <td class="text-center align-middle">
                                    @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                        <span class="form-control border-0 font-weight-bolder">
                                            {{ $bookingItem->discount_rate }}%
                                        </span>
                                    @endforeach
                                    @if($bookingItem->served_quantity_piece)
                                        <span class="form-control border-0 font-weight-bolder">
                                            {{ $bookingItem->discount_rate }}%
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="text-center align-middle">
                                    @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                        <span class="form-control border-0 font-weight-bolder">
                                            @money(($bookingItem->price_with_tax 
                                                * (100 - $bookingItem->discount_rate) / 100) 
                                                * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                        </span>
                                    @endforeach
                                    @if($bookingItem->served_quantity_piece)
                                        <span class="form-control border-0 font-weight-bolder">
                                            @money(($bookingItem->price_with_tax 
                                                * (100 - $bookingItem->discount_rate) / 100) 
                                                * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                        </span>
                                    @endif
                                </td>
                            @endif
                            <td class="text-right" style="width: 5%"></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td class="font-weight-bolder text-right border-bottom-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Gross Amount
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-bottom-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->gross_amount ?? 0, 'PHP')
                        </td>
                        @if(env('ITEM_DISCOUNT'))
                            <td class="text-right" style="width: 5%"></tr>
                        @endif
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Vatable Sales
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->vatable_sales ?? 0, 'PHP')
                        </td>
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Vat Amount
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->vat_amount ?? 0, 'PHP')
                        </td>
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Total Sales
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->served_quantity_total_payment ?? 0, 'PHP')
                        </td>
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Sales Discount
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            {{ $booking->sales_discount }}%
                        </td>
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Sales Discount Amount
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->sales_discount_amount ?? 0, 'PHP')
                        </td>
                    </tr>

                    <tr>
                        <td class="font-weight-bolder text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                            Total Price with Sales Discount
                        </td>
                        <td class="font-weight-bolder font-size-h4 text-right border-0" 
                            colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                            @money($booking->sales_discount_price ?? 0, 'PHP')
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="p-10">
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bolder">Cash</label>
                            <div class="input-group">
                                <input wire:model.debounce.1000ms="cash" name="cash" type="text" class="form-control text-right
                                    @error('cash') is-invalid  @enderror" placeholder="Enter cash.">
                            </div>

                            @error('cash')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer text-right">
        <button wire:click="checkout" class="btn btn-success font-weight-bolder px-8">
            Check Out
        </button>
    </div>
</div>