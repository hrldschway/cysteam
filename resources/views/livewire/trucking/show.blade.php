<div>
    <div class="row">
        <div class="d-flex"> 
            <div class="col-xl-3">
                @include('trucking.sales_summary')
            </div>
            <div class="col-xl-9">
                <div class="d-flex flex-wrap">
                    {{-- Total Total Trucking Items --}}
                    <div class="col-xl-4">
                        <div class="card card-custom  gutter-b">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="font-size-h3 font-weight-bolder">{{ $trucking->total_trucking_items }}</div>
                                        <div class="text-black-50 font-size-sm font-weight-bold">
                                            Total Trucking Items
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-truck-loading text-info icon-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Total Total Trucking Items --}}
        
                    {{-- Total Value of Items --}}
                    <div class="col-xl-4">
                        <div class="card card-custom  gutter-b">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="font-size-h3 font-weight-bolder">@money($trucking->value_of_items ?? 0, 'PHP')</div>
                                        <div class="text-black-50 font-size-sm font-weight-bold">
                                            Total Trucking Items Value
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Total Value of Items --}}
        
                    {{-- Total Trucking Items --}}
                    <div class="col-xl-4">
                        <div class="card card-custom  gutter-b">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="font-size-h3 font-weight-bolder">@money($trucking->purchase_price ?? 0, 'PHP')</div>
                                        <div class="text-black-50 font-size-sm font-weight-bold">
                                            Total Cost of Trucking
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Total Trucking Items --}}
        
                    {{-- Potential Profit --}}
                    <div class="col-xl-4">
                        <div class="card card-custom  gutter-b">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="font-size-h3 font-weight-bolder">@money($trucking->potential_profit ?? 0, 'PHP')</div>
                                        <div class="text-black-50 font-size-sm font-weight-bold">
                                            Potential Profit
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-chart-line text-primary icon-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Potential Profit --}}
                    <div class="col-xl-4">
                        <div class="card card-custom  gutter-b">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="font-size-h3 font-weight-bolder">@money($trucking->expenses->sum('amount') ?? 0, 'PHP')</div>
                                        <div class="text-black-50 font-size-sm font-weight-bold">
                                            Expenses
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-coins text-warning icon-2x"></i>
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
                                        <div class="font-size-h3 font-weight-bolder">@money($truckingCartSales ?? 0, 'PHP')</div>
                                        <div class="text-black-50 font-size-xs font-weight-bold text-justify" style="line-height: 10px !important">
                                            Sales based on Quantity Sold of Ending Inventory and Discount is not included.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8" style="height: 29rem">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header border-0 d-flex justify-content-center">
                                <h3 class="card-title text-dark">
                                    Trucking Steps
                                </h3>
                            </div>
                            <div class="card-body pt-0 mx-auto">
                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if (!$truckingItems->isNotEmpty())
                                            <span class="label label-rounded">1</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">Add Item</span>
                                    </div>
                                </div>
            
                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if (!$truckingItems->isNotEmpty())
                                            <span class="label label-rounded">2</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            @if ($truckingItems->isNotEmpty() && $trucking->is_closed == 0)
                                                <button wire:click="finalizeTruckingItems" type="submit" class="btn btn-primary">
                                                    <i class="flaticon-lock"></i>Finalize Trucking Items
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-secondary" style="cursor: not-allowed;" disabled>
                                                    <i class="flaticon-lock"></i>Finalize Trucking Items
                                                </button>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if ($trucking->is_closed && $trucking->generated_ending)
                                            <span class="label label-rounded label-success h-5 mb-0">
                                                <i class="fas fa-check text-white"></i>
                                            </span>
                                        @else
                                            <span class="label label-rounded">3</span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            @if (!$trucking->is_closed || $trucking->generated_ending)
                                                <button type="submit" class="btn btn-secondary flex-fill" style="cursor: not-allowed;" disabled>
                                                    Generate Ending Inventory
                                                </button>
                                            @else
                                                <button wire:click="confirm({{ $trucking->id }})" type="submit" class="btn btn-primary flex-fill">
                                                    Generate Ending Inventory
                                                </button>
                                            @endif
                                        </span>
                                    </div>
                                </div>
            
                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if ($trucking->generated_ending != 1)
                                            <span class="label label-rounded">4</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            @if ($trucking->generated_ending)
                                                <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="btn btn-primary">
                                                    View Ending Inventory
                                                </a>
                                            @elseif ($trucking->generated_ending != 1)
                                                <button class="btn btn-secondary flex-fill" style="cursor: not-allowed;" disabled>
                                                    View Ending Inventory
                                                </button>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if ($closed == 0 || $closed != $trucking->truckingItems->count())
                                            <span class="label label-rounded">5</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">Trucking has been completed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <a href="{{ route('truckings.truckingReport', $trucking->id) }}" class="btn btn-primary m-2">
            <i class="icon-xl la la-eye"></i> View Trucking Report
        </a>
    </div>

    <div class="d-flex row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Trucking Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>
                        @if ($trucking->is_closed == 0)
                            <button wire:click="confirmDeleteTrucking({{ $trucking->id }})" class="btn btn-danger font-weight-bolder m-2 d-inline" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted font-weight-bolder">Trucking ID</span>
                                            </td>
                                            <td class="font-weight-bolder">
                                                {{ $trucking->id }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Name</span>
                                            </td>
                                            <td>
                                                {{ $trucking->name }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Details</span>
                                            </td>
                                            <td>
                                                {{ $trucking->details }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">No. of Items</span>
                                            </td>
                                            <td>
                                                {{ $trucking->truckingItems()->count() }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Start Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">End Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                            </td>
                                        </tr>
        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        @include('trucking.trucking_item')
        @include('trucking.cart')
        @include('trucking.agent')
        @include('trucking.batch_delivery')
        @include('trucking.expense')
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, generate ending inventory!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.generateEndingInventory(event.detail.truckingId);
                    Swal.fire(
                        "Confirmed!",
                        "You are now able to generate ending inventory.",
                        "success"
                    );
                } else if (result.dismiss === "cancel") {
                    Swal.fire(
                        "Cancelled",
                        "You are unable to generate ending inventory.",
                        "error"
                    );
                }
            });
        });
    </script>
    <script>
        window.addEventListener('swal:confirmDeleteTrucking', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Please be sure that there are no trucking item/s remaining!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete trucking!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.deleteTrucking(event.detail.truckingId);
                }
            });
        });
    </script>
@endpush