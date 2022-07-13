<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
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
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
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
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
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
    <div class="row">   
        <div class="col-5">
            <div wire:ignore>
                <div class="input-group">
                    {{-- <div class="form-control"> --}}
                        <a class="btn bg-white font-weight-bold form-control" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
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
                    {{-- </div> --}}
                    <div class="input-group-append">
                        <button class="btn btn-sm btn-secondary" type="submit">Filter By Date</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="offset-2 col-5">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
    
                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="col-12 mt-4">
            <div class="card card-custom gutter-b">
                <!--begin::Header-->
                <div class="card-header pl-5">
                    <div class="card-title">
                        <h3 class="align-items-start flex-column mb-2">
                            Inventory Count Discrepancy
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('inventoryCountDiscrepancies.create') }}" class="btn btn-primary">
                            <i class="icon-xl la la-plus" text-success mr-5></i> Create Inventory Count Discrepancy
                        </a>
                        <a class="btn btn-primary ml-2" href="
                        {{ route('inventoryCountDiscrepancies.export', 
                        ['start' => $this->startDateRange, 'end' => $this->endDateRange])}}">
                            <i class="icon-xl la la-download"></i> Export
                        </a>
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                    @if ($inventoryCountDiscrepancies->isNotEmpty())
                        <!--begin::Shopping Cart-->
                        <div class="col-sm-12 table-responsive">
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <!--begin::Cart Header-->
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Cost</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Actual Inventory</th>
                                        <th class="text-center">Discrepancy</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <!--end::Cart Header-->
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
                                                            {{ strToUpper(substr($inventoryCountDiscrepancy->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}" 
                                                            class="line-height-sm">
                                                            {{ $inventoryCountDiscrepancy->item->name }}
                                                        </span>
                                                        <span class="text-muted d-block">
                                                            #{{ $inventoryCountDiscrepancy->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-md d-block mt-4">
                                                        {{ $inventoryCountDiscrepancy->quantity }}
                                                    </span>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-md d-block mt-4">
                                                        @if ($inventoryCountDiscrepancy->inventory)
                                                            @money($inventoryCountDiscrepancy->inventory->purchase_price ?? 0, 'PHP')
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
    
                                            <td>
                                                <div class="text-center">
                                                    <span class="text-dark-75 line-height-sm d-block mt-4">
                                                        {{ Carbon\Carbon::parse($inventoryCountDiscrepancy->date)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="font-weight-bolder">
                                                <div class="text-center mt-3">
                                                    <span>{{ $inventoryCountDiscrepancy->actual_inventory }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center mt-3">
                                                    <span>{{ $inventoryCountDiscrepancy->discrepancy }}</span>
                                                </div>
                                            </td>
    
                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    @if ($inventoryCountDiscrepancy->discrepancy > 0)
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                             
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('inventoryCountDiscrepancies.inventoryPurchasePrice', $inventoryCountDiscrepancy->id) }}" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-eye"></i></span>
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
                        <!--end::Shopping Cart-->
                    @endif
                </div>
                <!--end::Body-->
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