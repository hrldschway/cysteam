<div>
    <div class="card card-custom mb-10">
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Partner</span>
                                    </td>
                                    <td>
                                        @switch($wallet->partner_type)
                                            @case(App\Models\Customer::class)
                                                <a href="{{ route('customers.show', $wallet->partner->id) }}" target="_blank">
                                                    <span>{{ $wallet->partner->company }} ({{ $wallet->partner->personnel_name }})</span>
                                                @break
                                            @case(App\Models\Supplier::class)
                                                <a href="{{ route('suppliers.show', $wallet->partner->id) }}" target="_blank">
                                                    <span>{{ $wallet->partner->name }}</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Balance</span>
                                    </td>
                                    <td>
                                        @money($wallet->balance ?? 0, 'PHP')
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedWalletTransaction" name="walletTransaction" id="walletTransaction"
                            class="form-control searchable-select input-group-text">
                            <option value="All">All</option>
                            <option value="isBadOrder">Bad Order</option>
                            <option value="isClaim">Claim</option>
                            <option value="isPayment">Payment</option>
                            <option value="isCart">Cart</option>
                            <option value="isRefund">Refund</option>
                            <option value="isDeduction">Deduction</option>
                            <option value="isSalesReturn">Deduction</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Wallet Transaction
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Transaction</th>
                                    <th class="text-center">Amount</th>
                                    <th class="text-center">Remaining Amount</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Transaction Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ( $walletTransactions as $walletTransaction )
                                <tr>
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
                                                        Deductions ({{ $walletTransaction->source->deduction_type }})
                                                    </span>
                                                </a>
                                                @break
                                            @case(App\Models\Refund::class)
                                                <a href="{{ route('reports.refundShow', $walletTransaction->source_id) }}">
                                                    <span> Refund (ID: {{ $walletTransaction->source->id }})</span>
                                                </a>
                                                @break
                                            @case(App\Models\SalesReturn::class)
                                                <a href="{{ route('salesReturns.show', $walletTransaction->source->id) }}">
                                                    <span> Sales Return (ID: {{ $walletTransaction->source->id }})</span>
                                                </a>
                                                @break
                                        @endswitch
                                    </td>

                                    <td class="text-center">
                                        @if ($walletTransaction->source_type != 'App\Models\Payment')
                                            @money($walletTransaction->amount ?? 0, 'PHP')
                                        @else
                                            -@money($walletTransaction->amount ?? 0, 'PHP')
                                        @endif
                                    </td>
                                    
                                    <td class="text-center">
                                        @if ($walletTransaction->type == App\Enums\WalletTransactionType::FUND)
                                            @money($walletTransaction->remaining_amount ?? 0, 'PHP')
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $walletTransaction->type }}
                                    </td>

                                    <td class="text-center">
                                        {{ Carbon\Carbon::parse($walletTransaction->created_at)->format('F j, Y') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if(method_exists($walletTransactions, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $walletTransactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
  <script>
      $('#walletTransaction').on('change', function (e) {
          @this.set('selectedWalletTransaction', e.target.value);
      });
  </script>
@endpush
