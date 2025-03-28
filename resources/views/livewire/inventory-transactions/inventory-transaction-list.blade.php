<div>
    @if ($hasInventoryTransaction)
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Inventory Transactions
                    </h3>
                </div>
                <div class="card-toolbar">
                    <div wire:ignore>
                        <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                            title="Select dashboard daterange" data-placement="left">
                            <span class="text-muted font-size-base font-weight-bold mr-2"
                                id="kt_dashboard_daterangepicker_title">Custom Date</span>
                            <span class="text-primary font-size-base font-weight-bolder"
                                id="kt_dashboard_daterangepicker_date">
                                @if (request()->start)
                                    {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                @endif

                                @if (request()->end)
                                    {{ date('M j', strtotime(request()->end)) }}
                                @endif
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="col-md-12 d-flex px-0 mb-4">
                    <div class="col-md-6 pl-0 pr-2">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="item" name="item" id="item-select" class="form-control">
                                    <option value="All">All</option>
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Item <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 pr-0 pl-2">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="user" name="user" id="user-select" class="form-control">
                                    <option value="All">All</option>
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        User <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 d-flex px-0">
                    <div class="col-md-6 pl-0 pr-2">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="source" name="source" id="source-select" class="form-control">
                                    <option value="All">All</option>
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Source <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 pr-0 pl-2">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="brand" name="brand" id="brand-select" class="form-control">
                                    <option value="All">All</option>
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">Brand<i class="la la-filter"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div wire:loading class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                            aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">Loading...</span>
                    </div>
                </div>
                <div wire:loading.remove>
                    @if ($inventoryTransactions->isNotEmpty())
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>User</th>
                                        <th>Transaction Code</th>
                                        <th>Reference No</th>
                                        <th>Source</th>
                                        <th>Date</th>
                                        <th class="text-center">Debit</th>
                                        <th class="text-center">Credit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($inventoryTransactions as $inventoryTransaction)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if (method_exists($inventoryTransaction->item, 'thumbnails') && $inventoryTransaction->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $inventoryTransaction->item->thumbnails()->first()->thumbnail_url }}"
                                                            class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                @if ($inventoryTransaction->item)
                                                                    {{ strToUpper(substr($inventoryTransaction->item->name, 0, 3)) }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if ($inventoryTransaction->item)
                                                                <a
                                                                    href="{{ route('items.show', $inventoryTransaction->item->id) }}">
                                                                    {{ $inventoryTransaction->item->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if ($inventoryTransaction->user)
                                                    <div class="pb-2">
                                                        <a
                                                            href="{{ route('users.show', $inventoryTransaction->user->id) }}">
                                                            {{ $inventoryTransaction->user->name }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $inventoryTransaction->id }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="pb-2">
                                                    {{ $inventoryTransaction->reference_number }}
                                                </div>
                                            </td>

                                            <td>
                                                @if ($inventoryTransaction->source)
                                                    <div class="pb-2">
                                                        @if ($inventoryTransaction->source_type == App\Models\CartItem::class)
                                                            <a
                                                                href="{{ route('cart.details', $inventoryTransaction->source->cart->id) }}">
                                                                POS
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\ReceiptEntry::class)
                                                            <a
                                                                href="{{ route('purchaseOrders.show', $inventoryTransaction->source->purchaseOrderItem->purchaseOrder->id) }}">
                                                                Receipt Entry
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\InventoryCountDiscrepancy::class)
                                                            <a
                                                                href="{{ route('inventoryCountDiscrepancies.index', ['id' => $inventoryTransaction->source_id]) }}">
                                                                Inventory Count Discrepancy
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\TruckingItem::class)
                                                            <a
                                                                href="{{ route('truckings.endingInventory', $inventoryTransaction->source->trucking->id) }}">
                                                                Trucking
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\Refund::class)
                                                            <a
                                                                href="{{ route('reports.refunds', ['id' => $inventoryTransaction->source->id]) }}">
                                                                Refunds
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\AdjustmentRequestItem::class)
                                                            <a
                                                                href="{{ route('adjustments.show', $inventoryTransaction->source->adjustmentRequest->adjustment->id) }}">
                                                                Adjustments
                                                            </a>
                                                        @elseif($inventoryTransaction->source_type == App\Models\InventoryWithdrawalItem::class)
                                                            <a
                                                                href="{{ route('inventoryWithdrawals.show', $inventoryTransaction->source->inventoryWithdrawal->id) }}">
                                                                Inventory Withdrawal Item
                                                            </a>
                                                        @elseif(Route::has(lcfirst(Str::plural(class_basename($inventoryTransaction->source))) . '.show'))
                                                            <a
                                                                href="{{ route(lcfirst(Str::plural(class_basename($inventoryTransaction->source))) . '.show', $inventoryTransaction->source->id) }}">
                                                                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($inventoryTransaction->source_type)) }}
                                                            </a>
                                                        @else
                                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($inventoryTransaction->source_type)) }}
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="pb-2">
                                                    {{ Carbon\Carbon::parse($inventoryTransaction->date)->format('F j, Y') }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $inventoryTransaction->debit }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $inventoryTransaction->credit }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if (method_exists($inventoryTransactions, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $inventoryTransactions->links() }}
                                </div>
                            @endif
                        </div>
                    @else
                        <div wire:loading.remove wire:target="changeTabDisplay"
                            class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span
                                    class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path
                                                d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                fill="#000000" opacity="0.3" />
                                            <path
                                                d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                fill="#000000" />
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                <span class="text-lg text-dark mt-5">There are currently no inventory
                                    transactions.</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="my-5">
            <h2>
                Inventory Transactions
            </h2>
        </div>
        <div class="card">
            <div class="col-md-12 d-flex py-10">
                <div class="col-xl-6">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('images/svg/generals.svg') }}" />
                    </div>
                </div>
                <div class="col-xl-6 d-flex align-items-center">
                    <div class="">
                        <div class="text-justify">
                            <span class="text-xl">
                                An inventory transaction is a record of any movement or change in inventory, such as
                                purchases, sales, transfers, adjustments, or returns. These transactions are logged in
                                an
                                inventory system to track stock levels in real-time. The sum of all inventory
                                transactions
                                should align with the corresponding balances in the general inventory records, ensuring
                                accurate stock management and financial reporting.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderItemSelect();
            renderUserSelect();
            renderSourceSelect();
            renderBrandSelect();

            function renderItemSelect() {
                $('#item-select').select2({
                    placeholder: 'Select an item.',
                    width: "100%",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('inventoryTransactions.items') }}",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#item-select').on('change', function(e) {
                    @this.set('item', e.target.value);
                });
            }

            function renderUserSelect() {
                $('#user-select').select2({
                    placeholder: 'Select a user.',
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('inventoryTransactions.users') }}",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#user-select').on('change', function(e) {
                    @this.set('user', e.target.value);
                });
            }

            function renderSourceSelect() {
                $('#source-select').select2({
                    placeholder: 'Select a source.',
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('inventoryTransactions.sources') }}",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#source-select').on('change', function(e) {
                    @this.set('source', e.target.value);
                });
            }

            function renderBrandSelect() {
                $('#brand-select').select2({
                    placeholder: 'Select a brand.',
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('inventoryTransactions.brands') }}",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#brand-select').on('change', function(e) {
                    @this.set('brand', e.target.value);
                });
            }
        })
    </script>

    <script>
        $(function() {
            var start = moment("{{ request()->start ?? now() }}");
            var end = moment("{{ request()->end ?? now() }}");
            var startDate = "";
            var endDate = "";

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Today:';
                    range = start.format('MMM D');
                } else {
                    range = start.format('MMM D') + ' - ' + end.format('MMM D');
                }

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                    startDate: start,
                    endDate: end,
                    opens: 'left',
                    buttonClasses: ['btn btn-default'],
                    applyClass: 'btn-small btn-primary',
                    cancelClass: 'btn-small',
                    format: 'YYYY-MM-DD',
                    separator: ' to ',
                    locale: {
                        applyLabel: 'Submit',
                        fromLabel: 'From',
                        toLabel: 'To',
                        customRangeLabel: 'Custom Range',
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                            'September', 'October', 'November', 'December'
                        ],
                        firstDay: 1
                    }
                },
                function(start, end, label) {
                    console.log("Callback has been called!");
                    startDate = start;
                    endDate = end;

                    cb(start, end, '');

                });

            $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

                if (!startDate) {
                    @this.set('endDateRange', start.format('YYYY-MM-DD'));
                }
            });

        })
    </script>
    <script>
        $('#user').on('change', function(e) {
            @this.set('user', e.target.value);
        });

        $('#source').on('change', function(e) {
            @this.set('source', e.target.value);
        });

        $('#item').on('change', function(e) {
            @this.set('item', e.target.value);
        });

        $('#brand').on('change', function(e) {
            @this.set('brand', e.target.value);
        });
    </script>
@endpush
