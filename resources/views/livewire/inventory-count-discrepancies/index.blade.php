<div class="row">
    <div class="col-5">
        <div class="input-group">
            <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

            <div class="input-group-append">
                <button class="btn btn-sm btn-secondary" type="submit">Search</button>
            </div>
        </div>
    </div>

    <div class="offset-2 col-5">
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

    <div class="col-12 mt-4">
        <div class="card card-custom gutter-b">
            <!--begin::Header-->
            <div class="card-header pt-5 pl-5">
                <h3 class="card-title align-items-start flex-column mb-2"> Inventory Count Discrepancies</h3>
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
                                            @if ($inventoryCountDiscrepancy->item->thumbnails()->isNotEmpty())
                                            <img src="{{ Storage::url($inventoryCountDiscrepancy->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $inventoryCountDiscrepancy->item->thumbnails()->first()->file_name) }}"
                                                class="img-thumbnail text-center" style="height: 60px"
                                                alt="{{ $inventoryCountDiscrepancy->item->name }} image.">
                                            @else
                                            <div class="symbol symbol-60 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($inventoryCountDiscrepancy->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-1">
                                                        <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}">
                                                            {{ $inventoryCountDiscrepancy->item->name }}
                                                        </a>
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
                                                <span class="text-dark-75 line-height-sm d-block mt-4">
                                                    {{ Carbon\Carbon::parse($inventoryCountDiscrepancy->date)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="font-weight-bolder">
                                            @if (!$inventoryCountDiscrepancy->generalInventories()
                                                    ->where('date', '>=', Carbon\Carbon::today())->exists())
                                                @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                                ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                                'columnName' => 'actual_inventory',
                                                'value' => $inventoryCountDiscrepancy->actual_inventory], 
                                                key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id . '-actual_inventory' ))
                                            @else
                                                <div class="text-center mt-3">
                                                    <span>{{ $inventoryCountDiscrepancy->actual_inventory }}</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="font-weight-bolder mt-3">
                                                @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                                    ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                                     'columnName' => 'discrepancy',
                                                     'value' => $inventoryCountDiscrepancy->discrepancy], 
                                                     key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id 
                                                     . '-discrepancy'))
                                            </div>
                                        </td>
                                        <td>
                                            @if ($inventoryCountDiscrepancy->discrepancy <= 0)
                                                @if (!$inventoryCountDiscrepancy->generalInventories()
                                                    ->where('date', '>=', Carbon\Carbon::today())->exists())
                                                    <input wire:click="confirm({{ $inventoryCountDiscrepancy->id }})" type="submit" value="Save" class="btn-primary form-control flex-fill"/>
                                                @endif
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