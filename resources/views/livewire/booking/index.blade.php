<div wire:poll="refresh">
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="bullet bullet-bar bg-success align-self-stretch"></span>
                        <div class="d-flex flex-col ml-3">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                                {{ number_format($totalCompleted) }}
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Total Completed
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="bullet bullet-bar bg-danger align-self-stretch"></span>
                        <div class="d-flex flex-col ml-3">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                                {{ number_format($totalInprogress) }}
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Total In Progress
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="bullet bullet-bar bg-warning align-self-stretch"></span>
                        <div class="d-flex flex-col ml-3">
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                                {{ number_format($totalQuotation) }}
                            </span>
                            <span class="font-weight-bold text-muted  font-size-sm">
                                Total Quotation
                            </span>
                        </div>
                    </div>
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
                @if(env('BOOKING_APPROVAL'))
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                @endif
                <button onclick="openModalEvent('bookings.forms.create', {{ json_encode(['bookingModule' => App\Enums\BookingModule::QUOTATION]) }})" wire:loading.attr="disabled" wire:target="openQuotationModal" 
                    wire:click="openQuotationModal" class="btn btn-sm btn-primary cursor-pointer ml-2">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="openQuotationModal" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="openQuotationModal">Opening Modal...</span>
                    </div>
                    <div wire:loading.remove wire:target="openQuotationModal">
                        <i class="icon-md la la-plus"></i>
                        Create Quotation
                    </div>
                </button>

                <button onclick="openModalEvent('bookings.forms.create', {{ json_encode(['bookingModule' => App\Enums\BookingModule::BOOKING]) }})" wire:loading.attr="disabled" wire:target="openBookingModal" 
                    wire:click="openBookingModal" class="btn btn-sm btn-primary cursor-pointer ml-2">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="openBookingModal" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="openBookingModal">Opening Modal...</span>
                    </div>
                    <div wire:loading.remove wire:target="openBookingModal">
                        <i class="icon-md la la-plus"></i>
                        Create Booking
                    </div>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                @if (env('BOOKING_APPROVAL'))
                    <div class="col-md-4">
                        <div wire:ignore>
                            <div class="input-group w-100 d-flex flex-nowrap">
                                <select wire:model="selectedCheckoutStatus" name="status" id="checkout-status"
                                    class="form-control searchable-select">
                                    <option value="All">
                                        All
                                    </option>
                                    @foreach ($checkoutStateTypes as $checkoutStateType)
                                        <option value="{{ $checkoutStateType }}">
                                            {{ $checkoutStateType }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text" type="submit">
                                        Checkout State
                                        <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-md-4">
                    <div wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedStatus" name="status" id="status"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="isCompleted">
                                    Completed
                                </option>
                                <option value="isInprogress">
                                    In Progress
                                </option>
                                <option value="{{ App\Enums\BookingModule::QUOTATION }}">
                                    {{ App\Enums\BookingModule::QUOTATION }}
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
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedSalesperson" name="selectedSalesperson" id="salesperson-filter"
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
                <div wire:loading class="col-md-12 mt-8" wire:target="search">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">Loading...</span>
                    </div>
                </div>
                <div wire:loading.remove wire:target="search">
                    @if ($bookings->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Salesperson</th>
                                    <th>User</th>
                                    @if(env('TRUCKING'))
                                        <th>Trucking</th>
                                    @endif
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
                                                <div class="d-flex align-items-center">
                                                    @if($booking->booking_module == App\Enums\BookingModule::BOOKING)
                                                        @if ($booking->is_done == 1)
                                                            <span class="bullet bullet-bar bg-success align-self-stretch"></span>
                                                        @else
                                                            <span class="bullet bullet-bar bg-danger align-self-stretch"></span>
                                                        @endif
                                                    @else
                                                        <span class="bullet bullet-bar bg-warning align-self-stretch"></span>
                                                    @endif
                                                    @if($booking->customer)
                                                        @if ($booking->customer->file)
                                                            <a href="{{ $booking->customer->file->url }}" target="_blank"
                                                                class=" mr-3 ml-4">
                                                                <div class="rounded-sm"
                                                                    alt="image"
                                                                    style="
                                                                    position: relative;
                                                                    min-width: 50px;
                                                                    max-width:50px;
                                                                    min-height: 50px;
                                                                    max-height:50px;
                                                                    background-size: cover;
                                                                    background-position: center;
                                                                    background-repeat: no-repeat;
                                                                    background-image: url('{{ $booking->customer->file->url }}')"
                                                                    >
                                                                    @if(env('BOOKING_APPROVAL'))
                                                                        @switch($booking->checkout_status)
                                                                            @case(App\Enums\CheckoutStateType::DRAFT)
                                                                                <span class="label label-dot label-xl label-info" style="
                                                                                    top: -3px;
                                                                                    left: -3px;
                                                                                    position: absolute;
                                                                                "></span>
                                                                                @break
                                                                            @case(App\Enums\CheckoutStateType::UNDER_REVIEW)
                                                                                <span class="label label-dot label-xl label-warning" style="
                                                                                    top: -3px;
                                                                                    left: -3px;
                                                                                    position: absolute;
                                                                                "></span>
                                                                                @break
                                                                            @case(App\Enums\CheckoutStateType::REJECTED)
                                                                                <span class="label label-dot label-xl label-danger" style="
                                                                                    top: -3px;
                                                                                    left: -3px;
                                                                                    position: absolute;
                                                                                "></span>
                                                                                @break
                                                                            @case(App\Enums\CheckoutStateType::APPROVED)
                                                                                <span class="label label-dot label-xl label-success" style="
                                                                                    top: -3px;
                                                                                    left: -3px;
                                                                                    position: absolute;
                                                                                "></span>
                                                                                @break
                                                                            @default
                                                                        @endswitch
                                                                    @endif
                                                                </div>
                                                            </a>
                                                        @else
                                                            <div class="symbol symbol-50 symbol-light-primary mr-3 ml-4" style="position: relative">
                                                                <div class="symbol-label text-md">
                                                                    {{ getNameInitials($booking->customer->name) }}
                                                                </div>
                                                                @if(env('BOOKING_APPROVAL'))
                                                                    @switch($booking->checkout_status)
                                                                        @case(App\Enums\CheckoutStateType::DRAFT)
                                                                            <span class="label label-dot label-xl label-info" style="
                                                                                top: -3px;
                                                                                left: -3px;
                                                                                position: absolute;
                                                                            "></span>
                                                                            @break
                                                                        @case(App\Enums\CheckoutStateType::UNDER_REVIEW)
                                                                            <span class="label label-dot label-xl label-warning" style="
                                                                                top: -3px;
                                                                                left: -3px;
                                                                                position: absolute;
                                                                            "></span>
                                                                            @break
                                                                        @case(App\Enums\CheckoutStateType::REJECTED)
                                                                            <span class="label label-dot label-xl label-danger" style="
                                                                                top: -3px;
                                                                                left: -3px;
                                                                                position: absolute;
                                                                            "></span>
                                                                            @break
                                                                        @case(App\Enums\CheckoutStateType::APPROVED)
                                                                            <span class="label label-dot label-xl label-success" style="
                                                                                top: -3px;
                                                                                left: -3px;
                                                                                position: absolute;
                                                                            "></span>
                                                                            @break
                                                                        @default
                                                                    @endswitch
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="ml-3 line-height-md">
                                                    @if ($booking->customer)
                                                        <a class="d-flex flex-col"
                                                            href="{{ route('customers.show', $booking->customer->id) }}">
                                                            {{ $booking->customer->name }}
                                                        </a>
                                                    @endif
                                                    <span class="d-block text-muted font-weight-bold mr-2">
                                                        #{{ $booking->id }}
                                                    </span>
                                                    <span class="d-block text-muted text-sm whitespace-no-wrap">
                                                        {{ $booking->created_at->format('F j, Y h:i:s A') }}
                                                    </span>
                                                </div>
                                            </div>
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
                                            @if($booking->salesman)
                                                <a href="{{ route('users.show', $booking->salesman->id) }}" target="_blank">
                                                    {{ $booking->salesman->name }}
                                                </a>
                                            @endif
                                        </td>

                                        @if(env('TRUCKING'))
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
                                        @endif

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
                                            <div wire:ignore class="dropdown dropdown-inline">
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
                                                                <a onclick="openModalEvent('bookings.forms.create', {{ json_encode(['bookingModule' => $booking->booking_module, 'bookingId' => $booking->id]) }})" 
                                                                    class="navi-link cursor-pointer">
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
                    @else
                        @if($search)
                            <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <span class="text-lg text-dark mt-5">No results found for <strong>"{{ $search }}"</strong>.</span>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12 d-flex py-10">
                                <div class="col-xl-6">
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('images/svg/bookings.svg') }}" />
                                    </div>
                                </div>
                                <div class="col-xl-6 d-flex align-items-center">
                                    <div class="">
                                        <div class="text-justify">
                                            <span class="text-xl">
                                                Booking is the place where your customer makes a payment for products or services at your store. Simply put, every time a customer makes a purchase, they’re completing a point of sale transaction.
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function openModalEvent(modalName, jsonData) {
            Livewire.emit('openModal', modalName, jsonData);
        }
        $(document).ready(function(e) {

            $('#checkout-status').on('change', function(e) {
                @this.set('selectedCheckoutStatus', e.target.value);
            });

            $('#status').on('change', function(e) {
                @this.set('selectedStatus', e.target.value);
            });

            $('#salesperson-filter').on('change', function(e) {
                @this.set('selectedSalesperson', e.target.value);
            });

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
