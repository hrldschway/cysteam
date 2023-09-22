<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Link System Bank Transaction
            </h3>
        </div>
        <div class="card-toolbar">
            <div class="w-100 d-flex justify-content-end align-items-center">
                <span class="text-dark-50 font-weight-bold mr-2">Total:</span>
                <span class="text-dark-75 font-weight-bold">@money($bankTransaction->source_amount, 'PHP')</span>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">
                System Transaction
            </label>
            <div wire:ignore>
                <select wire:model="systemTransaction" id="transaction-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('systemTransaction')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        @if($systemBankTransactions->isNotEmpty())
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-0">Existing System Bank Transactions</label>
            <table
                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline gutter-b">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($systemBankTransactions as $systemBankTransaction)
                        <tr>
                            <td class="align-middle">
                                @switch($systemBankTransaction->source_type)
                                    @case(App\Models\Expense::class)
                                        <a href="{{ route('expenses.show', $systemBankTransaction->source_id) }}"
                                            target="_blank">
                                            {{ class_basename($systemBankTransaction->source_type) }}
                                        </a>
                                        @break
                                    @case(App\Models\PurchaseOrder::class)
                                        <a href="{{ route('purchaseOrders.show', $systemBankTransaction->source_id) }}"
                                            target="_blank">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </a>
                                        @break
                                    @case(App\Models\CashAdvanceTransaction::class)
                                        <a href="{{ route('cashAdvances.show', $systemBankTransaction->id) }}"
                                            target="_blank">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </a>
                                        @break
                                    @case(App\Models\Cart::class)
                                        <a href="{{ route('reports.receiptDetail', $systemBankTransaction->source_id) }}"
                                            target="_blank">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </a>
                                        @break
                                    @case(App\Models\AmortizationSchedule::class)
                                        <span class="text-dark-75">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </span>
                                        @break
                                    @case(App\Models\LoanPenalty::class)
                                        <span class="text-dark-75">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </span>
                                        @break
                                    @case(App\Models\Payment::class)
                                        <span class="text-dark-75">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($systemBankTransaction->source_type)) }}
                                        </span>
                                        @break
                                @endswitch
                            </td>
                            <td class="align-middle">
                                @money($systemBankTransaction->total, 'PHP')
                            </td>
                            <td class="text-right">
                                <a wire:click="delete({{ $systemBankTransaction->id }})"
                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" data-toggle="tooltip" data-title="Detach size">
                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if (method_exists($systemBankTransactions, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $systemBankTransactions->links() }}
                </div>
            @endif
        @else
            <div class="w-100 d-flex justify-content-center mb-10">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-5x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                    <span class="text-lg text-dark mt-5">There are currently no system bank transactions.</span>
                </div>
            </div>
        @endif

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="done" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="done">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="done" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="done">&nbsp;</span>
                    </div>
                    <span wire:loading.remove wire:target="done">Done</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderTransactionSelect();

        window.addEventListener('reset-system-bank-transaction-select', function($event) {
            $('#transaction-select').val('').trigger('change');
        });
        
        function renderTransactionSelect() {
            $('#transaction-select').select2({
                placeholder: 'Select a transaction.',
                width: "100%",
                ajax: {
                    url: @this.url,
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#transaction-select').on('change', function(e) {
                @this.set('systemTransaction', e.target.value);
            });
        }
    });
</script>
