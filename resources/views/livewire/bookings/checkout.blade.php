<div class="row">
    <div class="col-4">
        <div>
            @livewire('pos.salesman-list', ['modelId' => $booking->id, 'modelName' => class_basename($booking)], 
                key('salesman-list-' . auth()->user()->id))
        </div>

        <div>
            @livewire('booking.booking-cart', ['bookingId' => $booking->id], 
                key('booking-cart-' . auth()->user()->id))
        </div>
    </div>

    <div class="col-8" id="cart">
        <div class="card card-custom gutter-b">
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
                                <th class="text-center">UOM</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Total Price</th>
                                <th class="text-center">Discount</th>
                                <th class="text-center">Disc Price</th>
                                <th class="text-right" style="width: 5%"></th>
                            </tr>
                        </thead>
                        <!--end::Cart Header-->
                        <tbody>
                            @foreach($booking->bookingItems as $bookingItem)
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

                                    <td class="text-center align-middle">
                                        @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @if($bookingItem->is_discount_percentage)
                                                    {{ $bookingItem->discount }}
                                                @else
                                                    @money($bookingItem->discount 
                                                        * $servedQuantitySize->total_quantity 
                                                        ?? 0, 'PHP')
                                                @endif
                                            </span>
                                        @endforeach
                                        @if($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @if($bookingItem->is_discount_percentage)
                                                    {{ $bookingItem->discount }}
                                                @else
                                                    @money($bookingItem->discount 
                                                        * $bookingItem->served_quantity_piece
                                                        ?? 0, 'PHP')
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="text-center align-middle">
                                        @foreach($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->price_with_discount
                                                    * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach
                                        @if($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->price_with_discount
                                                    * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                            </span>
                                        @endif
                                    </td>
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

                            @if($booking->customer->pricing && $booking->customer->pricing->is_percentage)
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
                            @else
                                <tr>
                                    <td class="font-weight-bolder text-right border-0" 
                                        colspan="@if(env('ITEM_DISCOUNT')) 5 @else 3 @endif">
                                        Sales Fixed Discount
                                    </td>
                                    <td class="font-weight-bolder font-size-h4 text-right border-0" 
                                        colspan="@if(env('ITEM_DISCOUNT')) 2 @else 1 @endif">
                                        @money($booking->sales_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endif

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
                    @if(!$booking->cart)
                        <div class="p-10">
                            <div class="row">
                                <div class="col-md-4"></div>
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <label class="col-4 font-weight-bolder text-right">Transaction Type:</label>
                                        <div class="col-7 text-right">
                                            <div class="d-flex justify-content-between">
                                                @foreach($cartPaymentTypes as $cartPaymentType)
                                                    <label class="radio mb-2">
                                                    <input wire:model="transactionType" type="radio"   
                                                        name="transactionType"
                                                        value="{{ $cartPaymentType }}">
                                                    <span class="mr-2"></span>{{ $cartPaymentType }}</label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @if($transactionType == App\Enums\CartPaymentType::CHEQUE)
                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Bank:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="bank" 
                                                    name="bank" type="text" class="form-control text-right
                                                    @error('bank') is-invalid  @enderror" placeholder="Enter bank name.">
                                                @error('bank')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Cheque No.:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="cheque" 
                                                    name="cheque" type="text" class="form-control text-right
                                                    @error('cheque') is-invalid  @enderror" 
                                                    placeholder="Enter cheque no.">
                                                @error('cheque')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Cheque Amount:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="cash" name="cash" type="text" 
                                                    class="form-control text-right @error('cash') is-invalid  @enderror" 
                                                    placeholder="Enter cheque amount.">
                                                @error('cash')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif
                                    @if($transactionType == App\Enums\CartPaymentType::CASH)
                                        @if ($booking->customer->wallet && $booking->customer->wallet->balance > 0)
                                            <div class="form-group row">
                                                <div class="col-4"></div>
                                                <div class="col-7 flex align-items-center">
                                                    <div class="flex-column justify-content-center ml-3">
                                                        <div class="font-weight-bolder">
                                                            Wallet Balance: @money($booking->customer->wallet->balance ?? 0, 'PHP')
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="font-weight-bolder col-4 mt-2 text-right">Wallet Amount:</label>
                                                <div class="col-7">
                                                    <input 
                                                        wire:model.debounce.800ms="walletAmount" 
                                                        name="wallet-amount" type="text" 
                                                        class="form-control text-right @error('walletAmount') is-invalid  @enderror" 
                                                        placeholder="Enter amount from wallet.">
                                                    @error('walletAmount')
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-4"></div>
                                                <div class="col-7 flex align-items-center">
                                                    <div class="flex-column justify-content-center ml-3">
                                                        <div class="font-weight-bolder">
                                                            Remaining Amount: @money($remainingAmount ?? 0, 'PHP')
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Cash Amount:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="cash" name="cash" type="text" 
                                                    class="form-control text-right @error('cash') is-invalid  @enderror" 
                                                    placeholder="Enter cash.">
                                                @error('cash')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="font-weight-bolder text-right border-0 col-4">
                                                Change:
                                            </label>
                                            <span class="font-weight-bolder font-size-h4 text-right border-0 col-7">
                                                @money($change ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    @endif

                                    @if($transactionType == App\Enums\CartPaymentType::CREDIT && $isCreditLimitReached)
                                        <div class="form-group row">
                                            <span class="font-weight-bolder font-size-h4 text-center border-0 col-12">
                                                The credit limit has been reached. You cannot use the credit option.
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @if(!$booking->cart && $booking->bookingItems()->exists())
                <div class="card-footer text-right">
                    <button wire:loading wire:target="checkout" class="btn btn-success px-8 mr-8"> <i class="spinner-border spinner-border-sm mr-2"></i> Checking Out... </button>
                    <button wire:loading.remove wire:target="checkout" wire:click="checkout" 
                        class="btn btn-success px-8 mr-8"
                        @if($isCreditLimitReached) disabled @endif> Check Out </button>
                </div>
            @endif
        </div>
    </div>
</div>