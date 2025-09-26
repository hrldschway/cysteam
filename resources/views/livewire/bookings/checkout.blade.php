<div wire:poll="refresh" class="row">
    <div class="col-4">
        <div>
            @livewire('pos.salesman-list', ['modelId' => $booking->id, 'modelName' => class_basename($booking)], key('salesman-list-' . auth()->user()->id))
        </div>

        <div>
            @livewire('booking.booking-cart', ['bookingId' => $booking->id], key('booking-cart-' . auth()->user()->id))
        </div>

        <div>
            @livewire('booking.booking-shipping-method', ['bookingId' => $booking->id])
        </div>
    </div>

    <div class="col-8" id="cart">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title d-flex justify-content-between">
                    <h3 class="card-label">
                        Cart
                    </h3>
                </div>
                <div class="card-toolbar">
                    @switch($booking->checkout_status)
                        @case(App\Enums\CheckoutStateType::DRAFT)
                            <span class="label label-light-info px-4 text-uppercase font-weight-bold label-pill label-inline">Draft</span>
                            @break
                        @case(App\Enums\CheckoutStateType::UNDER_REVIEW)
                            <span class="label label-light-warning px-4 text-uppercase font-weight-bold label-pill label-inline">Under Review</span>
                            @break
                        @case(App\Enums\CheckoutStateType::REJECTED)
                            <span class="label label-light-danger px-4 text-uppercase font-weight-bold label-pill label-inline">Rejected</span>
                            @break
                        @case(App\Enums\CheckoutStateType::APPROVED)
                            <span class="label label-light-primary px-4 text-uppercase font-weight-bold label-pill label-inline">Approved</span>
                            @break
                    @endswitch
                </div>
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
                            </tr>
                        </thead>
                        <!--end::Cart Header-->
                        <tbody>
                            @foreach ($booking->bookingItems as $bookingItem)
                                <tr class="item-wrapper" style="border-bottom: 0">
                                    <td class="align-middle">
                                        <div class="d-inline-flex flex-column">
                                            <a href="{{ route('items.show', $bookingItem->item->id) }}">
                                                {{ $bookingItem->item->name }}
                                            </a>
                                        </div>
                                        @if($bookingItem->item->brand)
                                            <span class="label label-sm label-light-gray label-inline text-truncate">
                                                {{ object_get($bookingItem->item->brand, 'name', null) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                {{ $servedQuantitySize->pivot_total }}
                                            </span>
                                        @endforeach
                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                {{ $bookingItem->served_quantity_piece }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                {{ $servedQuantitySize->unit_of_measurement }}
                                            </span>
                                        @endforeach
                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder mt-2">
                                                @money($bookingItem->taxed_price_with_markup * $servedQuantitySize->quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach

                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder mt-2">
                                                @money($bookingItem->taxed_price_with_markup ?? 0, 'PHP')
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->taxed_price_with_markup * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach
                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->taxed_price_with_markup * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @if ($bookingItem->is_discount_percentage)
                                                    {{ floatval($bookingItem->discount) }}%
                                                @else
                                                    @money($bookingItem->discount * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                                @endif
                                            </span>
                                        @endforeach
                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @if ($bookingItem->is_discount_percentage)
                                                    {{ floatval($bookingItem->discount) }}%
                                                @else
                                                    @money($bookingItem->discount * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                                @endif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center align-middle">
                                        @foreach ($bookingItem->served_quantity_sizes as $servedQuantitySize)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->price_with_discount * $servedQuantitySize->total_quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach
                                        @if ($bookingItem->served_quantity_piece)
                                            <span class="form-control border-0 font-weight-bolder">
                                                @money($bookingItem->price_with_discount * $bookingItem->served_quantity_piece ?? 0, 'PHP')
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            <tr>
                                <td class="font-weight-bolder text-right border-bottom-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Gross Amount
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-bottom-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->gross_amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td class="font-weight-bolder text-right border-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Item Discount Amount
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->item_discount_amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td class="font-weight-bolder text-right border-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Total Sales
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->served_quantity_total_payment ?? 0, 'PHP')
                                </td>
                            </tr>

                            @if ($booking->customer->pricing && $booking->customer->pricing->is_percentage)
                                <tr>
                                    <td class="font-weight-bolder text-right border-0"
                                        colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                        Sales Discount
                                    </td>
                                    <td class="font-weight-bolder font-size-h4 text-right border-0"
                                        colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                        {{ $booking->sales_discount }}%
                                    </td>
                                </tr>

                                <tr>
                                    <td class="font-weight-bolder text-right border-0"
                                        colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                        Sales Discount Amount
                                    </td>
                                    <td class="font-weight-bolder font-size-h4 text-right border-0"
                                        colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                        @money($booking->sales_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td class="font-weight-bolder text-right border-0"
                                        colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                        Sales Fixed Discount
                                    </td>
                                    <td class="font-weight-bolder font-size-h4 text-right border-0"
                                        colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                        @money($booking->sales_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endif

                            <tr>
                                <td class="font-weight-bolder text-right border-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Vatable Sales
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->vatable_sales ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td class="font-weight-bolder text-right border-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Vat Amount
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->vat_amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td class="font-weight-bolder text-right border-0"
                                    colspan="@if (config('company.item_discount')) 5 @else 3 @endif">
                                    Total Price with Sales Discount
                                </td>
                                <td class="font-weight-bolder font-size-h4 text-right border-0"
                                    colspan="@if (config('company.item_discount')) 2 @else 1 @endif">
                                    @money($booking->sales_discount_price ?? 0, 'PHP')
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    @if (!$booking->cart)
                        <div class="p-10">
                            <div class="row">
                                <div class="col-md-4"></div>
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <label class="col-4 font-weight-bolder text-right">Transaction Type:</label>
                                        <div class="col-7 text-right">
                                            <div class="d-flex justify-content-between">
                                                @foreach ($cartPaymentTypes as $cartPaymentType)
                                                    <label class="radio mb-2">
                                                        <input wire:model="transactionType" type="radio"
                                                            name="transactionType" value="{{ $cartPaymentType }}">
                                                        <span class="mr-2"></span>{{ $cartPaymentType }}</label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @if ($transactionType == App\Enums\CartPaymentType::CHEQUE)
                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Bank:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="bank" name="bank" type="text"
                                                    class="form-control text-right
                                                    @error('bank') is-invalid @enderror"
                                                    placeholder="Enter bank name.">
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
                                                <input wire:model.debounce.800ms="cheque" name="cheque"
                                                    type="text"
                                                    class="form-control text-right
                                                    @error('cheque') is-invalid @enderror"
                                                    placeholder="Enter cheque no.">
                                                @error('cheque')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">Cheque
                                                Amount:</label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="cash" name="cash"
                                                    type="text"
                                                    class="form-control text-right @error('cash') is-invalid @enderror"
                                                    placeholder="Enter cheque amount.">
                                                @error('cash')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif
                                    @if ($transactionType == App\Enums\CartPaymentType::CASH)
                                        @if ($booking->customer->wallet && $booking->customer->wallet->balance > 0)
                                            <div class="form-group row">
                                                <div class="col-4"></div>
                                                <div class="col-7 flex align-items-center">
                                                    <div class="flex-column justify-content-center ml-3">
                                                        <div class="font-weight-bolder d-flex align-items-center">
                                                            Use Wallet
                                                            <div
                                                                class="relative inline-block w-10 ml-2 align-middle select-none transition duration-200 ease-in mt-2">
                                                                <input
                                                                    wire:key="booking-checkout-{{ $booking->id }}-wallet-toggle"
                                                                    @if (!$isUseWallet) wire:click='$emit("openModal", "modal.wallet.use-wallet", {{ json_encode(['customerId' => $booking->customer->id]) }})' @endif
                                                                    type="checkbox" name="toggle" id="toggle"
                                                                    @if ($isUseWallet) checked @endif
                                                                    class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer">

                                                                <label for="toggle"
                                                                    class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                                            </div>

                                                            @if ($isUseWallet)
                                                                <div wire:key="booking-checkout-{{ $booking->id }}-wallet"
                                                                    class="ml-2 cursor-pointer"
                                                                    wire:click='$emit("openModal", "modal.wallet.use-wallet", {{ json_encode(['customerId' => $booking->customer->id, 'walletTransactionIds' => $selectedWalletTransactions, 'walletAmount' => $walletAmount]) }})'>
                                                                    <i class="las la-plus text-success icon-lg"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="wallet_amount"
                                                    class="col-md-4 col-form-label text-md-right">Wallet
                                                    Amount:</label>

                                                <span class="col-md-6 col-form-label">
                                                    @money($walletAmount, 'PHP')
                                                </span>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-4"></div>
                                                <div class="col-7 flex align-items-center">
                                                    <div class="flex-column justify-content-center ml-3">
                                                        <div class="font-weight-bolder">
                                                            Remaing Amount: @money($remainingAmount ?? 0, 'PHP')
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="form-group row">
                                            <label class="font-weight-bolder col-4 mt-2 text-right">
                                                Cash Amount:
                                            </label>
                                            <div class="col-7">
                                                <input wire:model.debounce.800ms="cash" name="cash"
                                                    type="text"
                                                    class="form-control text-right @error('cash') is-invalid @enderror"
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

                                    @if ($transactionType == App\Enums\CartPaymentType::CREDIT && $isCreditLimitReached)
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
            <div class="card-footer text-right">
                @if (config('modules.booking_approval'))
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
