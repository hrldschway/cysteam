<div>
    <div class="card card-custom">
        <div class="card-header d-flex">
            <div class="card-title">
                <h3 class="card-label">
                    {{ $customer->customer_name }}'s Wallet
                </h3>
            </div>

            <div class="card-toolbar">
                <button wire:click="close" class="btn btn-danger mr-2">
                    <i class="las la-times"></i>
                </button>

                <button wire:click="useWallet" class="btn btn-primary">
                    <i class="las la-check"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($walletTransactions as $walletTransaction)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <input wire:model="selectedWalletTransactions" wire:key="wallet-transaction-{{ $walletTransaction }}"
                                        value="{{ $walletTransaction->id }}" type="checkbox" class="form-checkbox h-5 w-5 text-green-500 mr-3">

                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block">
                                            @switch($walletTransaction->source_type)
                                                @case("App\Models\Claim")
                                                    <span> Claim </span>
                                                    @if ($walletTransaction->source->claimType->title)
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }} ( {{ $walletTransaction->source->claimType->title }} ) </span>
                                                    @else
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }}</span>
                                                    @endif
                                                    @break
                                                @case("App\Models\BadOrder")
                                                    <span>Bad Order</span>
                                                    @if ($walletTransaction->source->reference_number)
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->reference_number }} )</span>
                                                    @else
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }}</span>
                                                    @endif
                                                    @break
                                                @case("App\Models\Deduction")
                                                    <span> Deduction </span>
                                                    @if ($walletTransaction->source->deduction_type)
                                                        <span class="text-info">ID: {{ $walletTransaction->source->id }} ( {{ $walletTransaction->source->deduction_type }} )</span>
                                                    @else
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }}</span>
                                                    @endif
                                                    @break
                                                @case("App\Models\Refund")
                                                    <span> Refund </span>
                                                    @if ($walletTransaction->source->cartItem->cart)
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->cartItem->cart->dr_number }} )</span>
                                                    @else
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->cartItem->cart->si_number }} )</span>
                                                    @endif
                                                    @break
                                                @case("App\Models\SalesReturn")
                                                    <span>Sales Return</span>
                                                    @if ($walletTransaction->source->reference_number)
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->reference_number }} )</span>
                                                    @else
                                                        <span class="text-info"> ID: {{ $walletTransaction->source->id }}</span>
                                                    @endif
                                                    @break
                                                @default
                                            @endswitch
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="ml-3">
                                    <span class="text-dark-75 line-height-sm d-block">
                                        @money($walletTransaction->remaining_amount ?? 0, 'PHP')
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
