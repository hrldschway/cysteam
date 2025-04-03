<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Wallet
                </h3>
            </div>
            <div class="card-toolbar">
                <button wire:click="$emit('openModal', 'deduction.payment-deductions.form', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})" class="btn btn-sm btn-primary">
                    <i class="flaticon-add icon-md"></i>
                    Add Manual Deduction
                </button>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($walletTransactions->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Source</th>
                                    <th>Amount</th>
                                </thead>
                                <tbody>
                                    @foreach ($walletTransactions as $walletTransaction)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <label class="checkbox checkbox-square">
                                                        <input wire:model="selectedWalletTransactions" wire:key="wallet-transaction-{{ $walletTransaction }}"
                                                        value="{{ $walletTransaction->id }}" type="checkbox" name="Checkboxes13_1">
                                                        <span class="mr-3"></span>
                                                    </label>
                
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            @switch($walletTransaction->source_type)
                                                                @case("App\Models\Claim")
                                                                    <span> Claim ID:&nbsp;</span>
                                                                    @if ($walletTransaction->source->claimType->title)
                                                                        <span class="text-info">{{ $walletTransaction->source->id }} ( {{ $walletTransaction->source->claimType->title }} ) </span>
                                                                    @else
                                                                        <span class="text-info">{{ $walletTransaction->source->id }}</span>
                                                                    @endif
                                                                    @break
                                                                @case("App\Models\BadOrder")
                                                                    <span>Bad Order ID:&nbsp;</span>
                                                                    @if ($walletTransaction->source->reference_number)
                                                                        <span class="text-info">{{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->reference_number }} )</span>
                                                                    @else
                                                                        <span class="text-info">{{ $walletTransaction->source->id }}</span>
                                                                    @endif
                                                                    @break
                                                                @case("App\Models\Deduction")
                                                                    <div class="d-flex flex-col">
                                                                        <div class="d-flex align-items-center">
                                                                            <span> Deduction ID:&nbsp;</span>
                                                                            <span class="text-info">
                                                                                {{ $walletTransaction->source->id }} ( {{ $walletTransaction->source->deductionType->title ?? $walletTransaction->source->deduction_type }} )
                                                                            </span>
                                                                        </div>
                                                                        @if($walletTransaction->source->description)
                                                                            <span class="text-sm text-muted mt-1">
                                                                                {{ $walletTransaction->source->description }}
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    @break
                                                                @case("App\Models\Refund")
                                                                    <span> Refund ID:&nbsp;</span>
                                                                    @if ($walletTransaction->source->cartItem->cart)
                                                                        <span class="text-info">{{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->cartItem->cart->dr_number }} )</span>
                                                                    @else
                                                                        <span class="text-info">{{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->cartItem->cart->si_number }} )</span>
                                                                    @endif
                                                                    @break
                                                                @case("App\Models\SalesReturn")
                                                                    <span>Sales Return ID:&nbsp;</span>
                                                                    @if ($walletTransaction->source->reference_number)
                                                                        <span class="text-info">{{ $walletTransaction->source->id }} ( Reference No.: {{ $walletTransaction->source->reference_number }} )</span>
                                                                    @else
                                                                        <span class="text-info">{{ $walletTransaction->source->id }}</span>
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
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <span class="text-lg text-dark mt-5">There are currently no wallet transactions.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

