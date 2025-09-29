<div>
    <style>
        .cursor-pointer {
            cursor: pointer !important;
        }
        .cursor-pointer:hover {
            background-color: #f4f4f4;
        }
        

        
        /* Enhanced badge styling */
        .badge-pill {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Statistics cards hover effect */
        .card.bg-light-success:hover {
            background-color: rgba(27, 197, 189, 0.15) !important;
        }
        
        .card.bg-light-warning:hover {
            background-color: rgba(255, 168, 0, 0.15) !important;
        }
        
        .card.bg-light-danger:hover {
            background-color: rgba(246, 78, 96, 0.15) !important;
        }
    </style>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Purchase Order Items Summary
                </h3>
            </div>
            <div class="card-toolbar">
                @if($hasFilters)
                    <button class="btn btn-sm btn-light-danger mr-2" wire:click="clearAllFilters" data-toggle="tooltip" title="Clear all active filters">
                        <i class="la la-times icon-md"></i>
                        Clear Filters
                    </button>
                @endif
                <button class="btn btn-sm btn-primary" wire:click="exportExcel">
                    <i class="la la-download icon-md"></i>
                    Export
                </button>
            </div>
        </div>
  
        <div class="card-body pt-5">
            {{-- Delivery Status Statistics - Compact Layout --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card card-custom bg-light-light">
                        <div class="card-body p-4">
                            @if($hasFilters)
                                {{-- Filtered Results --}}
                                <div class="d-flex align-items-center mb-3">
                                    <i class="flaticon-funnel text-info font-size-lg mr-2"></i>
                                    <span class="text-dark-75 font-weight-bold">Filtered Results</span>
                                    <span class="badge badge-light-info ml-2 font-size-sm">Active Filters</span>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-success rounded">
                                            <span class="bullet bullet-dot bg-success mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Fully Delivered</span>
                                                <div class="text-muted font-size-sm">Complete</div>
                                            </div>
                                            <span class="badge badge-success font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['completed']) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-warning rounded">
                                            <span class="bullet bullet-dot bg-warning mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Partially Delivered</span>
                                                <div class="text-muted font-size-sm">Incomplete</div>
                                            </div>
                                            <span class="badge badge-warning font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['partial']) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-danger rounded">
                                            <span class="bullet bullet-dot bg-danger mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Pending Delivery</span>
                                                <div class="text-muted font-size-sm">Awaiting</div>
                                            </div>
                                            <span class="badge badge-danger font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['pending']) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                @if($totalStats)
                                    {{-- Total Statistics --}}
                                    <div class="separator separator-dashed my-3"></div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="flaticon2-pie-chart-4 text-muted font-size-lg mr-2"></i>
                                        <span class="text-dark-50 font-weight-bold">All Records (Total)</span>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center p-2 border border-success border-dashed rounded">
                                                <span class="bullet bullet-dot bg-success mr-2"></span>
                                                <div class="flex-grow-1">
                                                    <span class="text-dark-50 font-weight-bold font-size-sm">Total Complete</span>
                                                </div>
                                                <span class="badge badge-light-success font-weight-bold">
                                                    {{ number_format($totalStats['completed']) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center p-2 border border-warning border-dashed rounded">
                                                <span class="bullet bullet-dot bg-warning mr-2"></span>
                                                <div class="flex-grow-1">
                                                    <span class="text-dark-50 font-weight-bold font-size-sm">Total Partial</span>
                                                </div>
                                                <span class="badge badge-light-warning font-weight-bold">
                                                    {{ number_format($totalStats['partial']) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center p-2 border border-danger border-dashed rounded">
                                                <span class="bullet bullet-dot bg-danger mr-2"></span>
                                                <div class="flex-grow-1">
                                                    <span class="text-dark-50 font-weight-bold font-size-sm">Total Pending</span>
                                                </div>
                                                <span class="badge badge-light-danger font-weight-bold">
                                                    {{ number_format($totalStats['pending']) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                {{-- No Filters - Simple Layout --}}
                                <div class="d-flex align-items-center mb-3">
                                    <i class="flaticon2-pie-chart-4 text-primary font-size-lg mr-2"></i>
                                    <span class="text-dark-75 font-weight-bold">Delivery Statistics</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-success rounded">
                                            <span class="bullet bullet-dot bg-success mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Fully Delivered</span>
                                                <div class="text-muted font-size-sm">Complete deliveries</div>
                                            </div>
                                            <span class="badge badge-success font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['completed']) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-warning rounded">
                                            <span class="bullet bullet-dot bg-warning mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Partially Delivered</span>
                                                <div class="text-muted font-size-sm">Incomplete deliveries</div>
                                            </div>
                                            <span class="badge badge-warning font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['partial']) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light-danger rounded">
                                            <span class="bullet bullet-dot bg-danger mr-3"></span>
                                            <div class="flex-grow-1">
                                                <span class="text-dark font-weight-bold">Pending Delivery</span>
                                                <div class="text-muted font-size-sm">Awaiting delivery</div>
                                            </div>
                                            <span class="badge badge-danger font-size-lg font-weight-bold">
                                                {{ number_format($deliveryStats['pending']) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Section --}}
            <div class="row mb-5">
                <div class="col-md-6" wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedDeliveryStatus" name="filterDeliveryStatus" id="filterDeliveryStatus"
                            class="form-control searchable-select">
                            @foreach ($deliveryStatuses as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text">
                                Delivery Status
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" wire:ignore>
                    <div class="input-group border border-muted rounded">
                        <a class="btn bg-white font-weight-bold form-control" id="kt_po_items_daterangepicker" data-toggle="tooltip" title="Select daterange" data-placement="left">
                            <span class="text-muted text-nowrap font-size-base font-weight-bold mr-2" id="kt_po_items_daterangepicker_title">
                                Select Date Range
                            </span>
    
                            <span class="text-primary font-size-base font-weight-bolder" id="kt_po_items_daterangepicker_date">
                                @if(request()->start)
                                    {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                @endif
                                @if(request()->end)
                                    {{ date('M j', strtotime(request()->end)) }}
                                @endif
                            </span>
                        </a>
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-secondary" type="submit">Filter By Date</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($purchaseOrderItems->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>P.O #</th>
                                    <th>Supplier</th>
                                    <th>Item</th>
                                    <th>Ordered Qty</th>
                                    <th>Received Qty</th>
                                    <th>Undelivered Qty</th>
                                    <th class="cursor-pointer" wire:click="sortByColumn('created_at')">
                                        Date Created
                                        @if($sortBy === 'created_at')
                                            @if($sortDirection === 'asc')
                                                <i class="fas fa-sort-up"></i>
                                            @else
                                                <i class="fas fa-sort-down"></i>
                                            @endif
                                        @else
                                            <i class="fas fa-sort text-muted"></i>
                                        @endif
                                    </th>
                                </thead>
                                <tbody>
                                    @foreach ($purchaseOrderItems as $purchaseOrderItem)
                                        <tr>
                                            <td>
                                                @php
                                                    $deliveryStatus = $this->getDeliveryStatus($purchaseOrderItem);
                                                    $statusClass = $deliveryStatus === 'completed' ? 'bg-success' : 
                                                                  ($deliveryStatus === 'partial' ? 'bg-warning' : 'bg-danger');
                                                @endphp
                                                <div class="d-flex align-items-center">
                                                    <span class="bullet bullet-bar {{ $statusClass }} align-self-stretch mr-2"></span>
                                                    <div class="d-flex flex-column">
                                                        <span class="label label-inline label-primary text-truncate">
                                                            {{ $purchaseOrderItem->purchaseOrder->purchase_order_no }}
                                                        </span>
                                                        @if($purchaseOrderItem->purchaseOrder->purchaseRequest && $purchaseOrderItem->purchaseOrder->purchaseRequest->user)
                                                            <span class="text-muted text-sm">
                                                                {{ $purchaseOrderItem->purchaseOrder->purchaseRequest->user->name }} {{ $purchaseOrderItem->id }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('suppliers.show', $purchaseOrderItem->purchaseOrder->supplier->id) }}">
                                                    {{ $purchaseOrderItem->purchaseOrder->supplier->name }}
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('items.show', $purchaseOrderItem->item->id) }}">
                                                    {{ $purchaseOrderItem->item->name }}
                                            </td>
                                            <td>
                                                {{ formattedNumber($purchaseOrderItem->quantity, 3) }}
                                            </td>
                                            <td>
                                                {{ formattedNumber($purchaseOrderItem->receiptEntryInventories->sum('quantity'), 3) }}
                                            </td>
                                            <td>
                                                {{ formattedNumber($purchaseOrderItem->quantity - $purchaseOrderItem->receiptEntryInventories->sum('quantity'), 3) }}
                                            </td>
                                            <td>
                                                <span class="text-uppercase whitespace-no-wrap">
                                                    {{ date('M j, Y', strtotime($purchaseOrderItem->created_at)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($purchaseOrderItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $purchaseOrderItems->links() }}
                                </div>
                            @endif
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
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no purchaseOrderItems.</span>
                                    @endif
                                </div>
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
        $(function(){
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

                $('#kt_po_items_daterangepicker_date').html(range);
                $('#kt_po_items_daterangepicker_title').html(title);
            }

            $('#kt_po_items_daterangepicker').daterangepicker(
                {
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
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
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

            // Listen for filter clearing event from Livewire
            Livewire.on('filtersCleared', function() {
                // Reset the daterangepicker display
                $('#kt_po_items_daterangepicker_date').html('');
                $('#kt_po_items_daterangepicker_title').html('Select Date Range');
                
                // Reset the daterangepicker to default dates
                $('#kt_po_items_daterangepicker').data('daterangepicker').setStartDate(moment());
                $('#kt_po_items_daterangepicker').data('daterangepicker').setEndDate(moment());
                
                // Reset the delivery status filter to "All"
                $('#filterDeliveryStatus').val('All').trigger('change');
            });

            // Delivery Status Filter
            $('#filterDeliveryStatus').on('change', function(e) {
                @this.set('selectedDeliveryStatus', e.target.value);
            });
        })
    </script>
@endpush