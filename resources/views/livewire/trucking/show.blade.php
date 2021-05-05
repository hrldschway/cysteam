<div class="row">
    {{-- Total Total Trucking Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $trucking->total_trucking_items }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Trucking Items
                </span>
            </div>
        </div>
    </div>
    {{-- Total Total Trucking Items --}}

    {{-- Total Value of Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($trucking->value_of_items
                    ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Trucking Items Value
                </span>
            </div>
        </div>
    </div>
    {{-- Total Value of Items --}}

    {{-- Total Trucking Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                    @money($trucking->purchase_price ?? 0, 'PHP')
                </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Cost of Trucking
                </span>
            </div>
        </div>
    </div>
    {{-- Total Trucking Items --}}

    {{-- Potential Profit --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                    @money($trucking->potential_profit ?? 0, 'PHP')
                </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Potential Profit
                </span>
            </div>
        </div>
    </div>
    {{-- Potential Profit --}}

    {{-- Total Sales of Carts --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                    @money($trucking->carts->sum('total_sales') ?? 0, 'PHP')
                </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Carts
                </span>
            </div>
        </div>
    </div>
    {{-- Total Sales of Carts --}}


    
    <!--begin::Card-->
    <div class="col-md-12">
        <div class="d-flex justify-content-end">
            <a href="{{ route('truckings.truckingReport', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-receipt"></i> Print
            </a>
        </div>
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Trucking Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <div>
                        @if ($trucking->end_at <= Carbon\Carbon::today())
                            @if ($trucking->is_closed != 1)
                                <button wire:click="confirm({{ $trucking->id }})" type="submit" class="btn-primary form-control flex-fill">
                                    Generate Ending Inventory
                                </button>
                            @elseif($trucking->is_closed == 1)
                                <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                                    View Ending Inventory
                                </a>
                            @endif
                        @endif
                    </div>
    
                    <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>
                    @if ($trucking->is_closed == 0)
                        <form class="d-inline" action="{{ route('truckings.destroy', $trucking->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    @endif
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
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
                            <!--end: Datatable-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->

    <div class="col-md-12">
        @include('trucking.trucking_item')
        @include('trucking.cart')
        @include('trucking.agent')
        @include('trucking.batch_delivery')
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
@endpush