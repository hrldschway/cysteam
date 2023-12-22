<div>
    <div wire:loading class="col-md-12 my-3">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        @if ($walletTransactions->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg" style="margin-top: 0 !important">
                        <thead>
                            <th></th> 
                            <th>Source</th>
                            <th>Amount</th>
                            <th>Remaining Amount</th>
                        </thead>
    
                        <tbody>
                            @foreach ($walletTransactions as $walletTransaction)
                                <tr>
                                    <td></td>
                                    <td>
                                        @switch($walletTransaction->source_type)
                                            @case(App\Models\BadOrder::class)
                                                <a href="{{ route('badOrders.show', $walletTransaction->source->id) }}">
                                                    <span> Bad Order (ID: {{ $walletTransaction->source->id }})</span>
                                                </a>
                                                @break
                                            @case(App\Models\Claim::class)
                                                <a href="{{ route('claims.show', $walletTransaction->source->id) }}">
                                                    <span> Claim </span>
                                                </a>
                                                @break
                                            @case(App\Models\Payment::class)
                                                <a href="{{ route('payments.receipt', [$walletTransaction->wallet->partner_id, $walletTransaction->source_id]) }}">
                                                    <span>
                                                        Payment
                                                    </span><br>
                                                    <span class="text-info">
                                                        {{ $walletTransaction->source->transaction }}
                                                    </span>
                                                </a>
                                                @break
                                            @case(App\Models\Cart::class)
                                                <a href="{{ route('reports.receiptDetail', [$walletTransaction->wallet->partner_id, $walletTransaction->source_id]) }}">
                                                    <span>
                                                        Cart
                                                    </span><br>
                                                    <span class="text-info">
                                                        @if ($walletTransaction->source->si_number)
                                                            SI No.: {{ $walletTransaction->source->si_number }}
                                                        @elseif ($walletTransaction->source->dr_number)
                                                            DI No.: {{ $walletTransaction->source->dr_number }}
                                                        @else
                                                            Receipt No.: {{ $walletTransaction->source->reference_number }}
                                                        @endif
                                                    </span>
                                                </a>
                                                @break
                                            @case(App\Models\Deduction::class)
                                                <a href="{{ route('deductions.show', $walletTransaction->wallet->partner->id) }}">
                                                    <span>
                                                        Deductions ({{ $walletTransaction->source->deductionType->title ?? $walletTransaction->source->deduction_type }})
                                                    </span>
                                                </a>
                                                @break
                                            @case(App\Models\Refund::class)
                                                <a href="{{ route('reports.refundShow', $walletTransaction->source_id) }}">
                                                    <span> Refund (ID: {{ $walletTransaction->source->id }})</span>
                                                </a>
                                                @break
                                            @case("App\Models\SalesReturn")
                                                <a href="{{ route('reports.refundShow', $walletTransaction->source_id) }}">
                                                    <span> Sales Return (ID: {{ $walletTransaction->source->id }})</span>
                                                </a>
                                                @break
                                        @endswitch
                                    </td>

                                    <td>
                                        @if ($walletTransaction->type == App\Enums\WalletTransactionType::LESS)
                                            -
                                        @endif
                                        @money($walletTransaction->amount ?? 0, 'PHP')
                                    </td>

                                    <td>
                                        @if ($walletTransaction->type == App\Enums\WalletTransactionType::FUND)
                                            @money($walletTransaction->remaining_amount ?? 0, 'PHP')
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
    
                    @if (method_exists($walletTransactions, 'links'))
                        <div class="w-100 d-flex justify-content-center">
                            {{ $walletTransactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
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
