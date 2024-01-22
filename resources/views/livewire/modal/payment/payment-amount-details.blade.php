<div>
    <div class="card card-custom">
        <div class="card-header d-flex">
            <div class="card-title">
                <h3 class="card-label">
                    Amount Breakdown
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
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody> 
                    @foreach ($paymentAmountDetails as $paymentAmountDetail)
                        @if ($paymentAmountDetail->input_amount > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block">
                                                Cash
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
                            </tr>
                        @endif

                        @if ($paymentAmountDetail->wallet_amount > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block">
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
                                                                Deductions ({{ $walletTransaction->source->deductionType->title ?? $walletTransaction->source->deduction_type }})
                                                            </span>
                                                        </a>
                                                        @break
                                                @endswitch
                                            </span>
                                        </div>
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
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
