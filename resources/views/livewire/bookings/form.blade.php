<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if ($bookingId)
                        Edit
                    @else
                        Create
                    @endif
                    @if ($bookingModule == 'Booking' || (isset($booking) && $booking->booking_module == 'Booking'))
                        Booking
                    @else
                        Quotation
                    @endif
                </h3>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="save">
                    @csrf
                    {{-- Customer --}}
                    <div class="form-group row">
                        <label for="customer" class="col-md-4 col-form-label text-md-right">
                            Customer:
                        </label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select wire:model="selectedCustomer" name="customer" id="customer">
                                    <option value=""></option>
                                </select>
                            </div>

                            @error('selectedCustomer')
                                <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <a href="{{ route('customers.index') }}" target="_blank" class="btn-sm btn-light">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
                    {{-- Customer --}}

                    {{-- Salesperson --}}
                    <div class="form-group row">
                        <label for="customer" class="col-md-4 col-form-label text-md-right">
                            Salesperson:
                        </label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select wire:model.lazy="selectedSalesperson" name="salesperson" id="salesperson">
                                    <option value=""></option>
                                </select>
                            </div>

                            @error('selectedSalesperson')
                                <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Salesperson --}}

                    {{-- VAT Type --}}
                    <div class="form-group row">
                        <label for="vat_type" class="col-md-4 col-form-label text-md-right">
                            VAT Type:
                        </label>
                        <div class="col-md-6">
                            <select wire:model="vatType" name="vat_type" id="vat_type" 
                                    class="form-control @error('vatType') is-invalid @enderror">
                                <option value="vat_sale">VAT Sale</option>
                                <option value="zero_rated">Zero Rated</option>
                                <option value="vat_exempt">VAT Exempt</option>
                            </select>

                            @error('vatType')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            
                            <small class="form-text text-muted">
                                Select the appropriate VAT type for this booking.
                            </small>
                        </div>
                    </div>
                    {{-- VAT Type --}}

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label text-md-right">
                            Delivery Date:
                        </label>

                        <div class="col-md-6">
                            <div class="input-group date">
                                <input wire:model.lazy="deliveryDate" id="delivery-date" type="text"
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
                        </div>
                    </div>

                    {{-- Use Trucking --}}
                    @if ($bookingModule == 'Booking' || (isset($booking) && $booking->booking_module == 'Booking'))
                        <div class="form-group row">
                            <label for="customer" class="col-md-4 col-form-label text-md-right">
                                Use Trucking:
                            </label>
                            <div class="col-md-6">
                                <label class="mt-3 checkbox checkbox-outline checkbox-outline-2x checkbox-primary">
                                    <input wire:model="useTrucking" type="checkbox" />
                                    <span class="mr-1"></span>
                                </label>
                            </div>
                        </div>
                    @endif
                    {{-- Use Trucking --}}

                    @if ($useTrucking)
                        <div class="form-group row">
                            <label for="truckingId" class="col-md-4 col-form-label text-md-right">
                                Search Trucking:
                            </label>

                            <div class="col-md-6">
                                <input wire:model.debounce.500ms="truckingId" type="text"
                                    class="form-control text-right @error('truckingId') is-invalid @enderror"
                                    name="truckingId" placeholder="Search Trucking ID.">
                                <small class="form-text text-muted d-block font-italic">
                                    Input the Trucking ID of the trucking.
                                </small>

                                @error('truckingId')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    @if ($trucking)
                        <div class="form-group row">
                            <label for="truckingId" class="col-md-4 col-form-label text-md-right">
                                Selected Trucking:
                            </label>

                            <div class="col-md-6">
                                <div class="form-control border-0">
                                    <a href="{{ route('truckings.show', $trucking->id) }}">
                                        {{ $trucking->name }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- SI Number --}}
                    @if ($siNumber)
                        <div class="form-group row">
                            <label for="si_number" class="col-md-4 col-form-label text-md-right">
                                SI Number:
                            </label>

                            <div class="col-md-6">
                                <input wire:model.lazy="siNumber" id="si_number" type="text"
                                    class="form-control @error('si_number') is-invalid @enderror" name="si_number"
                                    value="{{ old('si_number', $booking->si_number ?? null) }}" placeholder="SI Number">

                                @error('si_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif
                    {{-- SI Number --}}

                    {{-- DR Number --}}
                    @if ($drNumber)
                        <div class="form-group row">
                            <label for="dr_number" class="col-md-4 col-form-label text-md-right">
                                DR Number:
                            </label>

                            <div class="col-md-6">
                                <input wire:model.lazy="drNumber" id="dr_number" type="text"
                                    class="form-control @error('dr_number') is-invalid @enderror" name="dr_number"
                                    value="{{ old('dr_number', $booking->dr_number ?? null) }}" placeholder="DR Number">

                                @error('dr_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif
                    {{-- DR Number --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:loading.attr="disabled" wire:target="save" type="submit"
                                class="btn btn-primary">
                                <div wire:loading wire:target="save">
                                    Saving
                                </div>
                                <div wire:loading.remove wire:target="save">
                                    Save
                                </div>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($bookingItemsWithNoTruckingItems && $bookingItemsWithNoTruckingItems->isNotEmpty())
        <div class="col-md-4">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Booking Items that are not included in Trucking.
                        </h3>
                    </div>
                </div>

                <div class="card-body">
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
        </div>
    @endif
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderCustomersSelect();
            renderSalespersonSelect();

            $('#customer').on('change', function(e) {
                @this.set('selectedCustomer', e.target.value);
            });

            $('#salesperson').on('change', function(e) {
                @this.set('selectedSalesperson', e.target.value);
            });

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

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $selectedCustomer }}")
                .text("{{ object_get(App\Models\Customer::find($selectedCustomer), 'name', null) }}");
            $("#customer").append($newOption).trigger('change');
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

            var $newOption = $("<option selected='selected'></option>")
                .val(@this.selectedSalesperson)
                .text(@this.selectedSalespersonText);
            $("#salesperson").append($newOption).trigger('change');
        }
    </script>
    <script>
        $(document).ready(function() {
            renderDatePicker();

            window.addEventListener('render-datepicker', event => {
                renderDatePicker();
            });
        });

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
@endpush
