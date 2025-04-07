<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Projected Inventory Withdrawals
                </h3>
            </div>
            <div class="card-toolbar">
                <button class="btn btn-sm btn-primary"
                wire:click="$emit('openModal', 'accounting.cash-flow.projected-inventory-withdrawals.form', {{ json_encode(['cashflowTemplateId' => $cashflowTemplateId]) }})">
                    <i class="flaticon-add icon-md"></i>
                    Create Projection
                </button>
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="col-md-12 px-0 d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="form-group mb-0" style="width: 100%">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="d-flex rounded border border-gray-500 p-1">
                    <div class="d-flex flex-col mr-5">
                        <div class="d-flex align-items-center">
                            <span class="text-dark-75 font-weight-bold mr-1">From: </span>
                            <div wire:ignore class="input-group date">
                                <input wire:model="startDateRange" id="from-datepicker" type="text" class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @error('startDateRange')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="d-flex flex-col mr-5">
                        <div class="d-flex align-items-center">
                            <span class="text-dark-75 font-weight-bold mr-1">To: </span>
                            <div wire:ignore class="input-group date">
                                <input wire:model="endDateRange" id="to-datepicker" type="text" class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @error('endDateRange')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="dateType" id="date-type" name="date-type" class="form-control searchable-select">
                                <option value="date">Date</option>
                                <option value="claimed_date">Claimed Date</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($projectedInventoryWithdrawals->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Description</th>
                                    <th>Value</th>
                                    <th>Date</th>
                                    <th>Claimed Date</th>
									<th>Is Confirmed</th>
									<th>Is Claimed</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($projectedInventoryWithdrawals as $projectedInventoryWithdrawal)
                                        <tr>
                                            <td>
                                                {{ $projectedInventoryWithdrawal->description }}
                                            </td>
                                            <td>
                                                @money($projectedInventoryWithdrawal->value ?? 0, 'PHP')
                                            </td>
											<td>
                                                {{ date('F j, Y', strtotime($projectedInventoryWithdrawal->date)) }}
                                            </td>
											<td>
                                                @if($projectedInventoryWithdrawal->claimed_date)
                                                    {{ date('F j, Y', strtotime($projectedInventoryWithdrawal->claimed_date)) }}
                                                @endif
                                            </td>
											<td>
                                                @if($projectedInventoryWithdrawal->is_confirmed)
                                                    <i wire:click="markAsConfirm({{ $projectedInventoryWithdrawal->id }})" class="far fa-check-square text-success cursor-pointer"></i>
                                                @else
                                                    <i wire:click="markAsConfirm({{ $projectedInventoryWithdrawal->id }})" class="far fa-square text-success cursor-pointer"></i>
                                                @endif
                                            </td>
											<td>
                                                @if($projectedInventoryWithdrawal->is_claimed)
                                                    <i wire:click="markAsClaim({{ $projectedInventoryWithdrawal->id }})" class="far fa-check-square text-success cursor-pointer"></i>
                                                @else
                                                    <i wire:click="markAsClaim({{ $projectedInventoryWithdrawal->id }})" class="far fa-square text-success cursor-pointer"></i>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a wire:click="delete({{ $projectedInventoryWithdrawal->id }})"
                                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete projected inventory withdrawal" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($projectedInventoryWithdrawals, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $projectedInventoryWithdrawals->links() }}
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
                                        <span class="text-lg text-dark mt-5">There are currently no projected inventory withdrawals.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="close" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderDateTypeSelect();
        renderFromDatepicker();
        renderToDatepicker();

        function renderDateTypeSelect() {
            $('#date-type').select2({
                placeholder: 'Select date.',
                width: "100%",
            });

            $('#date-type').on('change', function(e) {
                @this.set('dateType', e.target.value);
            });
        }

        function renderFromDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>', 
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "bottom right",
                    templates: arrows,
                    width: "150px",
                    format: 'yyyy-mm-dd',
                    autoclose: true
                });
            });

            $('#from-datepicker').on('change', function(e) {
                @this.set('startDateRange', e.target.value);
            });
        }

        function renderToDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "bottom right",
                    templates: arrows,
                    width: "150px",
                    format: 'yyyy-mm-dd',
                    autoclose: true
                });
            });

            $('#to-datepicker').on('change', function(e) {
                @this.set('endDateRange', e.target.value);
            });
        }
    })
</script>