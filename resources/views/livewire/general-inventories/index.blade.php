<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title my-10 col-md-12">
            <div class="col-md-10">
                <h3 class="card-label">
                    General Inventory
                </h3>
            </div>
            <div class="col-md-2">
                <div wire:ignore>
                    <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select dashboard daterange" data-placement="left">
                        <span class="text-muted font-size-base font-weight-bold mr-2"
                            id="kt_dashboard_daterangepicker_title">Custom Date</span>
                        <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                            @if(request()->start)
                                {{ date('M j', strtotime(request()->start)) . ' - ' }}
                            @endif
                            
                            @if(request()->end)
                                {{ date('M j', strtotime(request()->end)) }}
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </div>
      
        <div class="col-md-12 flex-col">
            <div class="d-flex flex-row mb-5">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group mr-2">
                            <select wire:model="item" name="item" id="item" class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Item<i class="la la-filter"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group mr-2">
                            <select wire:model="user" name="user" id="user" class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">User<i class="la la-filter"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex flex-row mb-5">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group mr-2">
                            <select wire:model="source" name="source" id="source" class="form-control searchable-select" style="width: 68%">
                                <option value="All">All</option>
                                @foreach($generalInventorySources as $source)
                                    <option value="{{ $source->source_type }}">
                                        {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($source->source_type == App\Models\AdjustmentRequestItem::class ? 'Adjustment' : $source->source_type)) }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Source<i class="la la-filter"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group mr-2">
                            <select wire:model="selectedBrand" name="brand" id="brand" class="form-control searchable-select" style="width: 68%">
                                <option value="All">All</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Brand<i class="la la-filter"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <!--begin: Datatable-->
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
                            @foreach($generalInventories as $generalInventory)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($generalInventory->item, 'thumbnails') &&
                                        $generalInventory->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $generalInventory->item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($generalInventory->item)
                                                    {{ strToUpper(substr($generalInventory->item->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if($generalInventory->item)
                                                    <a href="{{ route('items.show', $generalInventory->item->id) }}">
                                                        {{ $generalInventory->item->name }}
                                                    </a>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($generalInventory->user)
                                        <div class="pb-2">
                                            <a href="{{ route('users.show', $generalInventory->user->id) }}">
                                                {{ $generalInventory->user->name }}
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="text-center pb-2">
                                        {{ $generalInventory->id }}
                                    </div>
                                </td>

                                <td>
                                    <div class="pb-2">
                                        {{ $generalInventory->reference_number }}
                                    </div>
                                </td>

                                <td>
                                    @if($generalInventory->source)
                                        <div class="pb-2">
                                            @if($generalInventory->source_type == App\Models\CartItem::class)
                                                <a href="{{ route('cart.details', $generalInventory->source->cart->id) }}">
                                                    POS
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\ReceiptEntry::class)
                                                <a href="{{ route('purchaseOrders.show', $generalInventory->source->purchaseOrderItem->purchaseOrder->id) }}">
                                                    Receipt Entry
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\InventoryCountDiscrepancy::class)
                                                <a href="{{ route('inventoryCountDiscrepancies.index', ['id' => $generalInventory->source_id]) }}">
                                                    Inventory Count Discrepancy
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\TruckingItem::class)
                                                <a href="{{ route('truckings.endingInventory', $generalInventory->source->trucking->id) }}">
                                                    Trucking
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\Refund::class)
                                                <a href="{{ route('reports.refunds', ['id' => $generalInventory->source->id]) }}">
                                                    Refunds
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\AdjustmentRequestItem::class)
                                                <a href="{{ route('adjustments.show', $generalInventory->source->adjustmentRequest->adjustment->id) }}">
                                                    Adjustments
                                                </a>
                                            @elseif($generalInventory->source_type == App\Models\InventoryWithdrawalItem::class)
                                                <a href="{{ route('inventoryWithdrawals.show', $generalInventory->source->inventoryWithdrawal->id) }}">
                                                    Inventory Withdrawal Item
                                                </a>
                                            @elseif(Route::has(lcfirst(Str::plural(class_basename($generalInventory->source)))
                                            . '.show'))
                                                <a href="{{ route(lcfirst(Str::plural(class_basename($generalInventory->source))) . '.show', $generalInventory->source->id) }}">
                                                    {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($generalInventory->source_type)) }}
                                                </a>
                                            @else
                                                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($generalInventory->source_type)) }}
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="pb-2">
                                        {{ Carbon\Carbon::parse($generalInventory->date)->format('F j, Y') }}
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center pb-2">
                                        {{ $generalInventory->debit }}
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center pb-2">
                                        {{ $generalInventory->credit }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($generalInventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $generalInventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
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
            function (start, end, label) {
                console.log("Callback has been called!");
                startDate = start;
                endDate = end;

                cb(start, end, '');

            });

        $(document).on('click', '.daterangepicker .applyBtn', function (e) {
            @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
            @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

            if (!startDate) {
                @this.set('endDateRange', start.format('YYYY-MM-DD'));
            }
        });

    })

</script>
<script>
    $('#user').on('change', function (e) {
        @this.set('user', e.target.value);
    });

    $('#source').on('change', function (e) {
        @this.set('source', e.target.value);
    });

    $('#item').on('change', function (e) {
        @this.set('item', e.target.value);
    });

    $('#brand').on('change', function (e) {
            @this.set('selectedBrand', e.target.value);
    });

</script>
@endpush
