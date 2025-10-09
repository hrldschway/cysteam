<div>
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom card-stretch gutter-b shadow-sm">
                <div class="card-header border-0">
                    <h3 class="card-title font-weight-bolder text-dark">
                        <i class="flaticon2-file-1 text-primary mr-2"></i>Booking Information
                    </h3>
                </div>
                <div class="card-body pt-2">
                    <!-- Customer Info -->
                    <div class="d-flex align-items-center mb-6">
                        <div class="symbol symbol-45 symbol-circle mr-4">
                            <div class="symbol-label bg-light-primary">
                                <span class="font-weight-boldest text-primary font-size-lg">
                                    {{ strtoupper(substr($booking->customer->name ?? 'C', 0, 1)) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 line-height-md">
                            <div class="font-weight-bolder text-dark">{{ $booking->customer->name ?? 'N/A' }}</div>
                            <div class="text-muted font-size-sm">
                                Booking #{{ $booking->id }} • {{ $booking->booking_module ?? 'Booking' }}
                            </div>
                            <div class="text-muted font-size-xs">
                                <i class="flaticon2-calendar-4 mr-1"></i>Created: {{ $booking->created_at ? $booking->created_at->format('M d, Y - h:i:s A') : 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- VAT Type Display -->
                    <div class="bg-light-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} rounded p-4 mb-6">
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-35 symbol-circle symbol-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} mr-3">
                                <span class="symbol-label">
                                    <i class="flaticon2-{{ $booking->vat_type == 'vat_sale' ? 'percentage' : ($booking->vat_type == 'zero_rated' ? 'cancel' : 'shield') }} text-white font-size-h6"></i>
                                </span>
                            </div>
                            <div>
                                <div class="font-weight-bolder text-dark font-size-sm">VAT Type</div>
                                <div class="text-{{ $booking->vat_type == 'vat_sale' ? 'success' : ($booking->vat_type == 'zero_rated' ? 'info' : 'warning') }} font-weight-bold">
                                    @if($booking->vat_type == 'vat_sale')
                                        VAT Sale (12%)
                                    @elseif($booking->vat_type == 'zero_rated')
                                        Zero Rated (0%)
                                    @else
                                        VAT Exempt
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom card-stretch gutter-b shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex flex-col">
                                <!-- Redesigned radio button selection for DR/SI -->
                                <div class="mb-4">
                                    <label for="customer" class="block text-gray-700 text-sm font-bold mb-0">
                                        Receipt Number
                                    </label>
                                    <div class="row flex-column">
                                        <div class="col-12 mb-2">
                                            <label class="w-100 p-3 border rounded d-flex align-items-center justify-content-between plan-radio-label @if($receiptType === 'Delivery Receipt') border-primary shadow-sm @else border-gray-300 @endif" style="cursor:pointer; transition:box-shadow .2s;">
                                                <input type="radio" name="receiptType" value="Delivery Receipt" wire:model="receiptType" class="d-none">
                                                <span class="ml-1">
                                                    <span class="d-block font-weight-bold text-dark whitespace-no-wrap">Delivery Receipt</span>
                                                </span>
                                                @if($receiptType === 'Delivery Receipt')
                                                    <span class="badge badge-primary">Selected</span>
                                                @endif
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <label class="w-100 p-3 border rounded d-flex align-items-center justify-content-between plan-radio-label @if($receiptType === 'Sales Invoice') border-success shadow-sm @else border-gray-300 @endif" style="cursor:pointer; transition:box-shadow .2s;">
                                                <input type="radio" name="receiptType" value="Sales Invoice" wire:model="receiptType" class="d-none">
                                                <span class="ml-1">
                                                    <span class="d-block font-weight-bold text-dark whitespace-no-wrap">Sales Invoice</span>
                                                </span>
                                                @if($receiptType === 'Sales Invoice')
                                                    <span class="badge badge-success">Selected</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @if($hasReceiptNumber)
                                    <div class="d-flex align-items-center justify-content-between border-b border-gray-300 mb-2 px-3">
                                        <span class="text-lg font-bold text-center">
                                            {{ $receiptNumber }}
                                        </span> 
                                        <svg wire:click="refreshTheState" wire:loading.remove xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6 text-primary mb-1">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                        <span wire:loading wire:target="refreshTheState" class="spinner spinner-primary spinner-muted spinner-sm mr-6" role="status" aria-hidden="true"></span>
                                    </div>
                                @else
                                    <div class="d-flex align-items-center justify-content-between">
                                        <input wire:model.lazy="receiptNumber" type="text" placeholder="Enter @if($receiptType === 'si') SI @else DR @endif number"
                                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md mb-2 mr-2">
                                        <svg wire:click="refreshTheState" wire:loading.remove xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-7 w-7 text-primary">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                        <span wire:loading wire:target="refreshTheState" class="spinner spinner-primary spinner-muted spinner-sm mr-6" role="status" aria-hidden="true"></span>
                                    </div>
                                @endif
                                @if($bookingsCount > 1)
                                    <small class="bg-warning py-1 px-2 line-height-md text-white mb-2">
                                        There are pending bookings with the same @if($receiptType === 'Sales Invoice') SI @else DR @endif number in the past 7 days. 
                                        Please coordinate with your coworker to avoid duplication.
                                    </small>
                                @endif
                                @if($receiptNumber)
                                    <small class="bg-info py-1 px-2 line-height-md text-white">
                                        Automatically incremented from the previous @if($receiptType === 'Sales Invoice') SI @else DR @endif number.
                                    </small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="customer" class="block text-gray-700 text-sm font-bold mb-0">
                                            Due Date
                                        </label>
                                        <div class="input-group date" data-provide="datepicker">
                                            <input wire:model.lazy="selectedDueDate" id="due_date_at" type="text" class="form-control" readonly placeholder="Select date" value="{{ old('due_date_at', $selectedDueDate) }}"'/>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="la la-calendar-check-o"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="customer" class="block text-gray-700 text-sm font-bold mb-0">
                                            Receipt Date
                                        </label>
                                        <div class="input-group">
                                            <input wire:model.lazy="selectedReceiptDate" name="receipt_date" type="datetime-local" class="form-control" id="receipt-date"
                                                @if ($booking->receipt_date)
                                                    value="{{ old('receipt_date', date('Y-m-d\TH:i', strtotime($selectedReceiptDate))) }}"
                                                @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="customer" class="block text-gray-700 text-sm font-bold mb-0">
                                            Salesperson
                                        </label>
                                        <div wire:ignore>
                                            <select wire:model.lazy="selectedSalesperson" name="salesperson" id="salesperson">
                                                <option value=""></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-0">
                                            Shipping Method
                                        </label>
                                        <div wire:ignore>
                                            <select wire:model="shippingMethod" id="shipping-method-select" class="searchable-select w-100">
                                                <option value=""></option>
                                                @foreach ($shippingTypes as $shippingType)
                                                    <option value="{{ $shippingType }}">
                                                        {{ $shippingType }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label for="customer" class="block text-gray-700 text-sm font-bold mb-0">
                                            Description
                                        </label>
                                        <textarea wire:model.debounce.1500ms="description" id="description" placeholder="Enter description" class="form-control @error('description') is-invalid @enderror" rows="2" name="description"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/searchable-select.js') }}"></script>
<script>
    $(document).ready(function() {
        renderSalespersonSelect();

        $('#due_date_at').on('change', function (e) {
            @this.set('selectedDueDate', e.target.value);
        });

        $('#shipping-method-select').on('change', function(e) {
            @this.set('shippingMethod', e.target.value);
        });
    
        Livewire.on('setDueDate', message => {
            toastr.success(message);
        });

        Livewire.on('attachSalesman', message => {
            toastr.success(message);
        });

        Livewire.on('attachDescription', message => {
            toastr.success(message);
        });

        Livewire.on('attachShippingMethod', message => {
            toastr.success(message);
        });

        $('#receipt-date').on('change', function (e) {
            @this.set('selectedReceiptDate', e.target.value);
        });

        $('#description').on('change', function (e) {
            @this.set('description', e.target.value);
        });
    });

    function renderSalespersonSelect() {
        $('#salesperson').html('').select2({
            placeholder: 'Select a salesperson.',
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

        $('#salesperson').on('change', function (e) {
            @this.set('selectedSalesperson', e.target.value);
        });
    }
</script>
