<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    @if ($bookingId)
                        Update
                    @else
                        Create
                    @endif
                    {{ $bookingModule }}
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Customer
                </label>
                <div wire:ignore>
                    <select wire:model="customerId" id="customer"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('customerId')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Salesperson
                </label>
                <div wire:ignore>
                    <select wire:model="salespersonId" id="salesperson"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('salespersonId')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Delivery Date
                    </label>
                    <div class="input-group date">
                        <input wire:model="deliveryDate" id="delivery-date" type="text"
                            class="form-control datepicker @error('deliveryDate') is-invalid @enderror"
                            name="deliveryDate" readonly placeholder="Select date (OPTIONAL)" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>

                        @error('deliveryDate')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    @error('salespersonId')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @if (env('BOOKING_CUSTOM_PRICE'))
                <div class="d-flex align-items-center mb-4">
                    <label for="customer" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                        Custom Price:
                    </label>
                    <label class="checkbox checkbox-square checkbox-primary">
                        <input wire:model="isCustomPrice" type="checkbox" />
                        <span class="mr-1"></span>
                    </label>
                </div>
            @endif

            @if ($bookingModule == 'Booking' || (isset($booking) && $booking->booking_module == 'Booking'))
                <div class="d-flex align-items-center mb-4">
                    <label for="customer" class="block text-gray-700 text-sm font-bold mb-0 mr-2">Use Trucking:</label>
                    <label class="checkbox checkbox-square checkbox-primary">
                        <input wire:model="useTrucking" type="checkbox" />
                        <span class="mr-1"></span>
                    </label>
                </div>
            @endif

            @if ($useTrucking)
                <div class="mb-4">
                    <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-1">
                        Search Trucking:
                    </label>

                    <input wire:model.debounce.500ms="truckingId" type="text"
                        class="form-control text-right @error('truckingId') is-invalid @enderror"
                        placeholder="Search Trucking ID.">
                    <small class="form-text text-muted d-block font-italic">
                        Input the Trucking ID of the trucking.
                    </small>

                    @error('truckingId')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            @endif

            @if ($trucking)
                <div class="d-flex align-items-center mb-4">
                    <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                        Selected Trucking:
                    </label>
                    <a href="{{ route('truckings.show', $trucking->id) }}">
                        {{ $trucking->name }}
                    </a>
                </div>
            @endif

            @if ($siNumber)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        SI Number:
                    </label>

                    <input wire:model.lazy="siNumber" type="text" placeholder="Enter SI number"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('siNumber')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @endif

            @if ($drNumber)
                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        DR Number:
                    </label>

                    <input wire:model.lazy="drNumber" type="text" placeholder="Enter SI number"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('drNumber')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @endif
            @if ($bookingItemsWithNoTruckingItems && $bookingItemsWithNoTruckingItems->isNotEmpty())
                <div class="mb-4">
                    <div class="w-100 mt-3 p-5 border border-1 border-dark-50 rounded">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span class="text-lg text-dark-75 font-weight-bolder">
                                Booking Items that are not included in Trucking.
                            </span>
                        </div>
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookingItemsWithNoTruckingItems as $bookingItemsWithNoTruckingItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <a
                                                    href="{{ route('items.show', $bookingItemsWithNoTruckingItem->item_id) }}">
                                                    {{ object_get($bookingItemsWithNoTruckingItem->item, 'name') }}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="bg-white-50 flex justify-end mt-8">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="$emit('closeModal')" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>

                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="save"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                                role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="save">
                                Saving...
                            </span>
                        </div>
                        <span wire:loading.remove wire:target="save">
                            Save
                        </span>
                    </button>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderSalespersonSelect();
        renderCustomersSelect();
        renderDatePicker();

        window.addEventListener('render-salesperson-select', function($event) {
            renderSalespersonSelect($event.detail.salespersonId);
        });
    });

    function renderCustomersSelect() {
        $('#customer').select2({
            placeholder: 'Select a customer.',
            width: "100%",
            ajax: {
                url: "{{ route('bookings.customers') }}",
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('#customer').on('change', function(e) {
            @this.set('customerId', e.target.value);
        });

        if (@this.customerId) {
            var $newOption = $("<option selected='selected'></option>")
                .val(@this.customerId)
                .text(@this.customerName);
            $("#customer").append($newOption).trigger('change');
        }
    }

    function renderSalespersonSelect(salespersonId = null) {
        $('#salesperson').html('').select2({
            placeholder: 'Select a salesperson (OPTIONAL)',
            width: "100%",
            ajax: {
                url: "{{ route('bookings.salespersons') }}",
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('#salesperson').on('change', function(e) {
            @this.set('salespersonId', e.target.value);
        });

        var $newOption = $("<option selected='selected'></option>")
            .val(@this.salespersonId)
            .text(@this.salespersonName);
        $("#salesperson").append($newOption).trigger('change');
    }

    function renderDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        $('#delivery-date').on('change', function(e) {
            @this.set('deliveryDate', e.target.value);
        });
    }
</script>
