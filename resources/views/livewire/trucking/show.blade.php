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
                                        <div class="font-size-h3 font-weight-bolder">
                                            {{ $trucking->total_trucking_items }}
                                        </div>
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
                                        <div class="font-size-h3 font-weight-bolder">
                                            @money($trucking->value_of_items ?? 0, 'PHP')
                                        </div>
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
                                        <div class="font-size-h3 font-weight-bolder">
                                            @money($trucking->purchase_price ?? 0, 'PHP')
                                        </div>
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
                                        <div class="font-size-h3 font-weight-bolder">
                                            @money($trucking->potential_profit ?? 0, 'PHP')
                                        </div>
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
                                        <div class="font-size-h3 font-weight-bolder">
                                            @money($trucking->expenses('SUM(amount) as amount')->sum('amount') ?? 0, 'PHP')
                                        </div>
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
                                        <div class="font-size-h3 font-weight-bolder">
                                            @money($truckingCartSales ?? 0, 'PHP')
                                        </div>
                                        <div class="text-black-50 font-size-xs font-weight-bold text-justify"
                                            style="line-height: 10px !important">
                                            Sales based on Quantity Sold of Ending Inventory and Discount is not
                                            included.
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
                                        @if (!$trucking->truckingItems()->exists())
                                            <span class="label label-rounded">1</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i
                                                    class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">Add Item</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if (!$trucking->truckingItems()->exists())
                                            <span class="label label-rounded">2</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0"><i
                                                    class="fas fa-check text-white"></i></span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            @if ($trucking->truckingItems()->exists() && $trucking->is_closed == 0)
                                                <button wire:click="confirmFinalizeTruckingItems" type="submit"
                                                    class="btn btn-primary">
                                                    <i class="flaticon-lock"></i>Finalize Trucking Items
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-secondary"
                                                    style="cursor: not-allowed;" disabled>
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
                                            <button wire:click="confirmGenerateEndingInventory" type="submit"
                                                class="btn flex-fill @if (!$trucking->is_closed || $trucking->generated_ending) btn-secondary @else btn-primary @endif"
                                                @if (!$trucking->is_closed || $trucking->generated_ending) style="cursor: not-allowed;" disabled @endif>
                                                Generate Ending Inventory
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gutter-b">
                                    <div class="mr-3">
                                        @if ($trucking->generated_ending != 1)
                                            <span class="label label-rounded">4</span>
                                        @else
                                            <span class="label label-rounded label-success h-5 mb-0">
                                                <i class="fas fa-check text-white"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            @if ($trucking->generated_ending)
                                                <a href="{{ route('truckings.endingInventory', $trucking->id) }}"
                                                    class="btn btn-primary">
                                                    View Ending Inventory
                                                </a>
                                            @elseif ($trucking->generated_ending != 1)
                                                <button class="btn btn-secondary flex-fill"
                                                    style="cursor: not-allowed;" disabled>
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
                                            <span class="label label-rounded label-success h-5 mb-0">
                                                <i class="fas fa-check text-white"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <span class="font-weight-bold text-dark-75 font-size-md">
                                            Trucking has been completed
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="card card-custom bgi-no-repeat mb-6" 
                            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                            <div class="card-body">
                                <h6 class="text-dark-75 font-weight-bolder whitespace-no-wrap">Mode of Payment Sales</h6>
                                @if($paymentTypes->isNotEmpty())
                                    @foreach ($paymentTypes as $paymentType)
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="text-dark-50 text-md font-weight-bold">
                                                {{ $paymentType->payment_type }}
                                            </span>
                                            <span class="text-dark-75 text-md font-weight-bolder">
                                                @money($paymentType->total_sales ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="w-100 d-flex justify-content-between mt-5">
                                        <span class="w-100 text-muted text-center">
                                            No results found.
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <a href="{{ route('truckings.truckingReport', $trucking->id) }}" class="btn btn-sm btn-primary m-2">
            <i class="icon-md la la-eye"></i> View Trucking Report
        </a>
    </div>

    <div class="d-flex row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Trucking Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if ($trucking->is_closed == 0)
                            <button wire:click="confirmDeleteTrucking({{ $trucking->id }})"
                                class="btn btn-sm btn-danger font-weight-bolder m-2 d-inline" type="submit">
                                <i class="la la-trash"></i>
                            </button>
                        @endif
                        @if ($trucking->is_locked)
                            <button wire:click="confirmUnlockTrucking" id="unlock-trucking-btn"
                                class="btn btn-sm btn-danger btn-icon" data-toggle="tooltip" title="Unlock Trucking">
                                <i class="fas fa-lock"></i>
                            </button>
                        @else
                            <button wire:click="confirmLockTrucking" id="lock-trucking-btn"
                                class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip" title="Lock Trucking">
                                <i class="fas fa-lock-open"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body pt-0">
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
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Name</span>
                                            </td>
                                            <td>
                                                {{ $trucking->name }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Details</span>
                                            </td>
                                            <td>
                                                {{ $trucking->details }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">No. of Items</span>
                                            </td>
                                            <td>
                                                {{ $trucking->truckingItems()->count() }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Volume</span>
                                            </td>
                                                <td>
                                                    @if($trucking->volume)
                                                        {{ number_format($trucking->volume, 2) }}
                                                    @endif
                                                </td>
                                            <td class="text-right">
                                                @if($trucking->truckingItems->isNotEmpty())
                                                    <a wire:click="calculateVolume()" class="btn btn-sm btn-primary">
                                                        Calculate Volume
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Weight</span>
                                            </td>
                                            <td>
                                                @if($trucking->weight)
                                                    {{ number_format($trucking->weight, 2) }}
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                @if($trucking->truckingItems->isNotEmpty())
                                                    <a wire:click="calculateWeight()" class="btn btn-sm btn-primary">
                                                        Calculate Weight
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Start Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">End Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                            </td>
                                            <td></td>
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
        @livewire('trucking.trucking-items.index', ['truckingId' => $trucking->id], key('trucking-' . $trucking->id . '-trucking-items'))

        @livewire('trucking.trucking-carts', ['truckingId' => $trucking->id], key('trucking-' . $trucking->id . '-carts'))

        @livewire('trucking.trucking-agents', ['truckingId' => $trucking->id], key('trucking-' . $trucking->id . '-agents'))

        @livewire('trucking.trucking-batch-deliveries', ['truckingId' => $trucking->id], key('trucking-' . $trucking->id . '-batch-deliveries'))

        @livewire('trucking.trucking-expenses', ['truckingId' => $trucking->id], key('trucking-' . $trucking->id . '-expenses'))
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('add-tooltip', event => {
            $(function() {
                $('#unlock-trucking-btn').tooltip();
                $('#lock-trucking-btn').tooltip();
            });
        });
    </script>
@endpush
