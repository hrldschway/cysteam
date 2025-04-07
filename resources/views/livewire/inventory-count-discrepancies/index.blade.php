<div>
    <div class="col-md-12 px-0 d-flex gutter-b">
        <div class="col-xl-4 pl-0 pr-2">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalNegativeInventoryDiscrepancy }}</div>
                            <div class="text-black-50 font-size-md font-weight-bold">
                                Total Negative Inventory Discrepancy
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-minus text-danger icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 pr-2 pl-2">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalPositiveInventoryDiscrepancy }}</div>
                            <div class="text-black-50 font-size-md font-weight-bold">
                                Total Positive Inventory Discrepancy
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-plus text-success icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 pr-0 pl-2">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalEqualInventoryDiscrepancy }}</div>
                            <div class="text-black-50 font-size-md font-weight-bold">
                                Total Equal Inventory Discrepancy
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-equals text-primary icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="align-items-start flex-column mb-2">
                    Inventory Count Discrepancy
                </h3>
            </div>
            <div class="card-toolbar">
                <button wire:click="$emit('openModal', 'inventory-count-discrepancies.form')" class="btn btn-sm btn-primary">
                    <i class="flaticon-add icon-md" text-success mr-5></i> Create Inventory Count Discrepancy
                </button>
                <a class="btn btn-sm btn-primary ml-2" href="
                {{ route('inventoryCountDiscrepancies.export', 
                ['start' => $this->startDateRange, 'end' => $this->endDateRange])}}">
                    <i class="icon-md la la-download"></i> Export
                </a>
            </div>
        </div>
        <div class="card-body pt-5">
            <div class="col-md-12 d-flex px-0">
                <div class="col-md-6 pl-0 pr-2">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" placeholder="Search for..."/>
            
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 pl-2 pr-0">
                    <div wire:ignore>
                        <div class="input-group border border-muted rounded">
                            <a class="btn bg-white font-weight-bold form-control" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select daterange" data-placement="left">
                                <span class="text-muted text-nowrap font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">
                                    Select Date Range
                                </span>
        
                                <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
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
            </div>
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if($inventoryCountDiscrepancies->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Cost</th>
                                    <th>Date</th>
                                    <th>Size QTY</th>
                                    <th>UOM</th>
                                    <th>Actual Inventory</th>
                                    <th>Discrepancy</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inventoryCountDiscrepancies as $inventoryCountDiscrepancy)
                                    <tr>
                                        <td class="w-25">
                                            <div class="d-flex align-items-center">
                                                @if((method_exists($inventoryCountDiscrepancy->item, 'thumbnails') && $inventoryCountDiscrepancy->item->thumbnails()->isNotEmpty()))
                                                <img src="{{ $inventoryCountDiscrepancy->item->thumbnails()->first()->thumbnail_url }}"
                                                    class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ getNameInitials($inventoryCountDiscrepancy->item->name) }}
                                                    </div>
                                                </div>
                                                @endif
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}" 
                                                        class="line-height-sm">
                                                        {{ $inventoryCountDiscrepancy->item->name_with_brand }}
                                                    </span>
                                                    <span class="text-muted d-block">
                                                        #{{ $inventoryCountDiscrepancy->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $inventoryCountDiscrepancy->quantity }}
                                        </td>

                                        <td>
                                            @if ($inventoryCountDiscrepancy->inventory)
                                                @money($inventoryCountDiscrepancy->inventory->purchase_price ?? 0, 'PHP')
                                            @endif
                                        </td>

                                        <td>
                                            {{ Carbon\Carbon::parse($inventoryCountDiscrepancy->date)->format('M j, Y') }}
                                        </td>
                                        <td>
                                            @foreach ($inventoryCountDiscrepancy->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pb-3">
                                                    {{ round($size->pivot->total, 3) }}
                                                </span>
                                            @endforeach
        
                                            @if ($inventoryCountDiscrepancy->quantity_by_piece)
                                                <span
                                                    class="text-dark-75 line-height-sm d-block pb-3 align-self-center">
                                                    {{ round($inventoryCountDiscrepancy->quantity_by_piece, 3) }}
                                                </span>
                                            @endif
                                        </td>
        
                                        <td>
                                            @foreach ($inventoryCountDiscrepancy->sizes as $size)
                                                <a href="{{ route('sizes.show', $size->id) }}"
                                                    class="line-height-sm d-block pb-3" 
                                                    data-title="{{ $size->quantity }}pcs" data-toggle="tooltip">
                                                    {{ $size->unit_of_measurement }}
                                                </a>
                                            @endforeach
        
                                            @if ($inventoryCountDiscrepancy->quantity_by_piece)
                                                <span class="line-height-sm d-block pb-3">
                                                    {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="font-weight-bolder">
                                            <span>{{ $inventoryCountDiscrepancy->actual_inventory }}</span>
                                        </td>
                                        <td>
                                            <span>{{ $inventoryCountDiscrepancy->discrepancy }}</span>
                                        </td>

                                        <td class="text-right">
                                            @if ($inventoryCountDiscrepancy->discrepancy > 0 && $inventoryCountDiscrepancy->inventory != null)
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'inventory-count-discrepancies.update-price-form', {{ json_encode(['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id]) }})" class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i class="la la-edit"></i></span>
                                                                    <span class="navi-text">Update Discrepancy Cost</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($inventoryCountDiscrepancies, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $inventoryCountDiscrepancies->links() }}
                            </div>
                        @endif
                    </div>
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
                                <span class="text-lg text-dark mt-5">There are currently no inventory count discrepancies.</span>
                            @endif
                        </div>
                    </div>
                @endif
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

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker(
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

        })
    </script>
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, add to general inventory!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    console.log(@this.saveToGeneralInventory(event.detail.inventoryCountDiscrepancyId));
                    Swal.fire(
                        "Added successfully!",
                        "The inventory count discrepancy was added to general inventory.",
                        "success"
                    );
                } else if (result.dismiss === "cancel") {
                    Swal.fire(
                        "Cancelled",
                        "The inventory count discrepancy was not added to general inventory.",
                        "error"
                    );
                }
            });
        });
    </script>

@endpush