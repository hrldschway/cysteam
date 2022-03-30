<div>
    <div class="card card-custom">
        <div class="card-header d-flex">
            <div class="card-title">
                <h3 class="card-label">
                    Amount Distribution
                </h3>
            </div>

            <div class="card-toolbar">
                <button wire:click="close">
                    <i class="las la-times icon-lg text-danger"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Input Amount</th>
                        <th>Wallet Amount</th>
                    </tr>
                </thead>

                <tbody> 
                    @foreach ($payment->paymentAmountDetails as $paymentAmountDetail)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block">
                                            @if ($paymentAmountDetail->walletTransaction)
                                                @switch($paymentAmountDetail->walletTransaction->source_type)
                                                    @case(App\Models\BadOrder::class)
                                                        <a href="{{ route('badOrders.show', $paymentAmountDetail->walletTransaction->source->id) }}" target="_blank">
                                                            <span> Bad Order (ID: {{ $paymentAmountDetail->walletTransaction->source->id }})</span>
                                                        </a>
                                                        @break
                                                    @case(App\Models\Claim::class)
                                                        <a href="{{ route('claims.show', $paymentAmountDetail->walletTransaction->source->id) }}" target="_blank">
                                                            <span> Claim </span>
                                                        </a>
                                                        @break
                                                    @case(App\Models\Deduction::class)
                                                        <a href="{{ route('deductions.show', $paymentAmountDetail->walletTransaction->wallet->partner->id) }}">
                                                            <span>
                                                                Deductions ({{ $paymentAmountDetail->walletTransaction->source->deduction_type }})
                                                            </span>
                                                        </a>
                                                        @break
                                                @endswitch
                                            @else
                                                Cash
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="ml-3">
                                    <span class="text-dark-75 line-height-sm d-block">
                                        @money($paymentAmountDetail->input_amount ?? 0, 'PHP')
                                    </span>
                                </div>
                            </td>
                            
                            <td>
                                <div class="ml-3">
                                    <span class="text-dark-75 line-height-sm d-block">
                                        @money($paymentAmountDetail->wallet_amount ?? 0, 'PHP')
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
