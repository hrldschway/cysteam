
<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
                    <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">Custom</span>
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

    <!--begin::Header-->
    <div class="card-header pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2"> Inventory Count Discrepancies</h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body p-0">
        @if ($inventoryCountDiscrepancies->isNotEmpty())
            <!--begin::Shopping Cart-->
            <div class="table-responsive">
                <table class="table">
                    <!--begin::Cart Header-->
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 20%">Item</th>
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
                            <tr class="item-wrapper">
                                <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-success">
                                        <div class="symbol-label font-size-h5">
                                            {{ Str::upper(substr($inventoryCountDiscrepancy->item->name, 0, 3)) }}
                                        </div>
                                    </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-1">
                                                <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}">
                                                    {{ $inventoryCountDiscrepancy->item->name }}
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="text-center">
                                        <span>{{ $inventoryCountDiscrepancy->quantity }}</span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="text-center">
                                        {{ Carbon\Carbon::parse($inventoryCountDiscrepancy->date)->format('F j, Y') }}
                                    </div>
                                </td>
                                <td class="align-middle font-weight-bolder d-flex-inline">
                                    @if (!$inventoryCountDiscrepancy->generalInventory)
                                        @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                        ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                        'columnName' => 'actual_inventory',
                                        'value' => $inventoryCountDiscrepancy->actual_inventory], 
                                        key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id . '-actual_inventory'))
                                    @else
                                        <div class="text-center">
                                            <span>{{ $inventoryCountDiscrepancy->actual_inventory }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle font-weight-bolder d-flex-inline">
                                    @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                        ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                        'columnName' => 'discrepancy',
                                        'value' => $inventoryCountDiscrepancy->discrepancy], 
                                        key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id . '-discrepancy'))
                                </td>
                                <td>
                                    @if ($inventoryCountDiscrepancy->discrepancy != 0)
                                        @if (!$inventoryCountDiscrepancy->generalInventory)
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