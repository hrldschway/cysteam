<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Wallet Transactions
                </h3>
            </div>

            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group w-100 mr-3">
                        <select wire:model="selectedSource" name="source" id="source"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach($sources as $source)
                                <option value="{{ $source }}">{{ class_basename($source) }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"> Source
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div wire:ignore>
                    <div class="input-group w-100">
                        <select wire:model="selectedType" name="type" id="type"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"> Type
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
                    <div class="col-sm-12  table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th class="text-left">Source</th>
                                    <th class="text-left">Amount</th>
                                    <th class="text-left">Remaining Amount</th>
                                </tr>
                            </thead>
        
                            <tbody>
                                @foreach ($walletTransactions as $walletTransaction)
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
        $('#source').on('change', function (e) {
            @this.set('selectedSource', e.target.value);
        });
        $('#type').on('change', function (e) {
            @this.set('selectedType', e.target.value);
        });
    </script>
@endpush
