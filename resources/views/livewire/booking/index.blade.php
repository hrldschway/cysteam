<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ $totalCompleted }}
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Completed
                    </span>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ $totalInprogress }}
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total In Progress
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('bookings.create', ['bookingModule' => 'quotation']) }}" class="btn btn-primary mr-5">
                    <i class="icon-xl la la-plus" text-success mr-5></i>
                    Create Quotation
                </a>

                <a href="{{ route('bookings.create', ['bookingModule' => 'booking']) }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>
                    Create Booking
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div wire:ignore>
                        <div class="input-group w-100">
                            <select wire:model="selectedStatus" name="status" id="status"
                                class="form-control searchable-select" style="width: 60%">
                                <option value="All">
                                    All
                                </option>
                                <option value="isCompleted">
                                    Completed
                                </option>
                                <option value="isInprogress">
                                    In-progress
                                </option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Status
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div wire:ignore>
                        <div class="input-group w-100">
                            <select wire:model="selectedSalesperson" name="selectedSalesperson" id="salesperson"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($salespersons as $salesperson)
                                    <option value="{{ $salesperson->id }}">
                                        {{ $salesperson->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Salesperson
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($bookings->isNotEmpty())
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Salesperson</th>
                                        <th>Trucking</th>
                                        <th>Credit Limit</th>
                                        <th>Total Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if ($booking->customer)
                                                                {{ strToUpper(substr($booking->customer->company, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        @if ($booking->customer)
                                                            <a class="d-flex flex-col"
                                                                href="{{ route('customers.show', $booking->customer->id) }}">
                                                                @switch(1)
                                                                    @case(env('LENDING'))
                                                                        <span class="text-md font-weight-bolder">
                                                                            {{ $booking->customer->name }}
                                                                        </span>
                                                                        @if ($booking->customer->company)
                                                                            <span class="text-sm text-muted">
                                                                                {{ $booking->customer->company }}
                                                                            </span>
                                                                        @endif
                                                                    @break

                                                                    @case(env('RETAIL'))
                                                                        <span class="text-md font-weight-bolder">
                                                                            {{ $booking->customer->name }}
                                                                        </span>
                                                                        @if ($booking->customer->company)
                                                                            <span class="text-sm text-muted">
                                                                                {{ $booking->customer->company }}
                                                                            </span>
                                                                        @endif
                                                                    @break

                                                                    @default
                                                                        @if (env('DISTRIBUTOR_POS'))
                                                                            <span class="text-md font-weight-bolder">
                                                                                {{ $booking->customer->company }}
                                                                            </span>
                                                                            @if ($booking->customer->extension_name)
                                                                                <span class="text-sm text-muted">
                                                                                    {{ $booking->customer->extension_name }}
                                                                                </span>
                                                                            @endif
                                                                        @else
                                                                            <span class="text-md font-weight-bolder">
                                                                                {{ $booking->customer->personnel_name }}
                                                                            </span>
                                                                            @if ($booking->customer->company)
                                                                                <span class="text-sm text-muted">
                                                                                    {{ $booking->customer->company }}
                                                                                </span>
                                                                            @endif
                                                                        @endif
                                                                @endswitch
                                                            </a>
                                                        @endif
                                                        @if ($booking->booking_module == 'Quotation')
                                                            <label
                                                                class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px">
                                                                Quotation
                                                            </label>
                                                        @endif
                                                        <div class="d-flex align-items-center">
                                                            <span class="d-block text-muted font-weight-bold mr-2">
                                                                #{{ $booking->id }}
                                                            </span>
                                                            <span class="d-block text-muted">
                                                                {{ $booking->created_at->format('F j, Y h:i:s A') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($booking->is_done)
                                                    <span
                                                        class="font-weight-bolder label label-md label-light-success label-inline p-2 min-w-45px whitespace-no-wrap">
                                                        Completed
                                                    </span>
                                                @else
                                                    <span
                                                        class="font-weight-bolder label label-md label-light-danger label-inline p-2 min-w-45px whitespace-no-wrap">
                                                        In-progress
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($booking->salesperson)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $booking->salesperson->user->name }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($booking->trucking)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a
                                                                    href="{{ route('truckings.show', $booking->trucking->id) }}">
                                                                    {{ $booking->trucking->name }}
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($booking->credit_limit ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($booking->total_payment ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                {{-- <div class="d-inline-flex">
                                            <a href="{{ route('bookings.show', $booking->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            @if (!$booking->cart)
                                            <a href="{{ route('bookings.edit', $booking->id) }}"
                                                class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                                <i class="la la-edit"></i>
                                            </a>
                                            
                                                <form class="d-inline" action="{{ route('bookings.destroy', $booking->id)}}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                            </form>
                                            @endif
                                        </div> --}}

                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>

                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('bookings.show', $booking->id) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon">
                                                                        <i class="la la-eye"></i>
                                                                    </span>
                                                                    <span class="navi-text">
                                                                        View Details
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click.prevent="confirmDuplicateBooking({{ $booking->id }})"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon">
                                                                        <i class="flaticon2-copy"></i>
                                                                    </span>
                                                                    <span class="navi-text">
                                                                        Duplicate
                                                                    </span>
                                                                </a>
                                                            </li>

                                                            @if (!$booking->cart)
                                                                <li class="navi-item">
                                                                    <a href="{{ route('bookings.edit', $booking->id) }}"
                                                                        class="navi-link">
                                                                        <span class="navi-icon">
                                                                            <i class="la la-pencil"></i>
                                                                        </span>
                                                                        <span class="navi-text">
                                                                            Edit
                                                                        </span>
                                                                    </a>
                                                                </li>

                                                                <li class="navi-item">
                                                                    <a wire:click.prevent="confirmDeleteBooking({{ $booking->id }})"
                                                                        class="navi-link cursor-pointer"
                                                                        style="cursor: pointer">
                                                                        <span class="navi-icon">
                                                                            <i class="la la-trash"></i>
                                                                        </span>
                                                                        <span class="navi-text">
                                                                            Delete
                                                                        </span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $bookings->links() }}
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
        $('#status').on('change', function(e) {
            @this.set('selectedStatus', e.target.value);
        });
    </script>
    <script>
        $('#salesperson').on('change', function(e) {
            @this.set('selectedSalesperson', e.target.value);
        });
    </script>
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-booking').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Booking!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
