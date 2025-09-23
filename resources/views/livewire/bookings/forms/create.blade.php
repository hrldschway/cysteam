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

            {{-- VAT Type --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-3">
                    VAT Type
                </label>
                <div class="row" wire:ignore>
                    <!-- VAT Sale Card -->
                    <div class="col-md-4 mb-3">
                        <label class="vat-option cursor-pointer @if($vatType == 'vat_sale') selected @endif" data-vat-type="vat_sale" @if($vatType == 'vat_sale') data-selected="true" @endif>
                            <input wire:model="vatType" type="radio" name="vat_type" value="vat_sale" class="d-none" @if($vatType == 'vat_sale') checked @endif />
                            <div class="vat-card h-100 p-3 border rounded position-relative">
                                <div class="d-flex align-items-center">
                                    <div class="vat-icon mr-3">
                                        <div class="symbol symbol-45 symbol-circle symbol-success">
                                            <span class="symbol-label">
                                                <i class="flaticon2-percentage text-white font-size-h5"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="vat-details flex-grow-1">
                                        <h6 class="font-weight-bold text-dark mb-0">VAT Sale</h6>
                                        <p class="text-muted font-size-sm mb-0">Standard VAT</p>
                                        <div class="vat-price font-weight-bolder text-success font-size-lg">12%</div>
                                    </div>
                                </div>
                                <div class="vat-indicator">
                                    <div class="vat-radio-indicator">
                                        <i class="flaticon2-check-mark text-white font-size-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                    
                    <!-- Zero Rated Card -->
                    <div class="col-md-4 mb-3">
                        <label class="vat-option cursor-pointer @if($vatType == 'zero_rated') selected @endif" data-vat-type="zero_rated" @if($vatType == 'zero_rated') data-selected="true" @endif>
                            <input wire:model="vatType" type="radio" name="vat_type" value="zero_rated" class="d-none" @if($vatType == 'zero_rated') checked @endif />
                            <div class="vat-card h-100 p-3 border rounded position-relative">
                                <div class="d-flex align-items-center">
                                    <div class="vat-icon mr-3">
                                        <div class="symbol symbol-45 symbol-circle symbol-info">
                                            <span class="symbol-label">
                                                <i class="flaticon2-cancel text-white font-size-h5"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="vat-details flex-grow-1">
                                        <h6 class="font-weight-bold text-dark mb-0">Zero Rated</h6>
                                        <p class="text-muted font-size-sm mb-0">No VAT applied</p>
                                        <div class="vat-price font-weight-bolder text-info font-size-lg">0%</div>
                                    </div>
                                </div>
                                <div class="vat-indicator">
                                    <div class="vat-radio-indicator">
                                        <i class="flaticon2-check-mark text-white font-size-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                    
                    <!-- VAT Exempt Card -->
                    <div class="col-md-4 mb-3">
                        <label class="vat-option cursor-pointer @if($vatType == 'vat_exempt') selected @endif" data-vat-type="vat_exempt" @if($vatType == 'vat_exempt') data-selected="true" @endif>
                            <input wire:model="vatType" type="radio" name="vat_type" value="vat_exempt" class="d-none" @if($vatType == 'vat_exempt') checked @endif />
                            <div class="vat-card h-100 p-3 border rounded position-relative">
                                <div class="d-flex align-items-center">
                                    <div class="vat-icon mr-3">
                                        <div class="symbol symbol-45 symbol-circle symbol-warning">
                                            <span class="symbol-label">
                                                <i class="flaticon2-shield text-white font-size-h5"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="vat-details flex-grow-1">
                                        <h6 class="font-weight-bold text-dark mb-0">VAT Exempt</h6>
                                        <p class="text-muted font-size-sm mb-0">Exempt status</p>
                                        <div class="vat-price font-weight-bolder text-warning font-size-lg">Exempt</div>
                                    </div>
                                </div>
                                <div class="vat-indicator">
                                    <div class="vat-radio-indicator">
                                        <i class="flaticon2-check-mark text-white font-size-sm"></i>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                
                @error('vatType')
                    <div class="text-danger font-size-sm mt-2">
                        <i class="flaticon-warning text-danger mr-1"></i>
                        {{ $message }}
                    </div>
                @enderror
                
                <div class="text-muted font-size-xs mt-2">
                    <i class="flaticon-information text-primary mr-1"></i>
                    Select the appropriate VAT type for this booking.
                </div>
            </div>

            <style>
                .vat-card {
                    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                    border: 1px solid #E4E6EF !important;
                    background-color: #ffffff !important;
                    min-height: 85px;
                    position: relative;
                }
                
                .vat-option:not(.selected) .vat-card {
                    border-color: #E4E6EF !important;
                    background-color: #ffffff !important;
                    box-shadow: none !important;
                    transform: none !important;
                }
                
                .vat-option:hover .vat-card {
                    border-color: #3699FF !important;
                    box-shadow: 0 2px 8px rgba(54, 153, 255, 0.15);
                    transform: translateY(-1px);
                }
                
                /* VAT Selection Styles */
                .vat-indicator {
                    position: absolute;
                    bottom: 12px;
                    right: 12px;
                }
                
                .vat-radio-indicator {
                    width: 20px;
                    height: 20px;
                    border-radius: 50%;
                    background-color: #E4E6EF;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.3s ease;
                    border: 2px solid #E4E6EF;
                    opacity: 0.4;
                }
                
                .vat-radio-indicator i {
                    display: none;
                    color: white;
                    font-size: 12px;
                }
                
                /* SELECTED STATE - Using class selector */
                .vat-option.selected .vat-card {
                    border: 2px solid #3699FF !important;
                    background-color: #F3F6FF !important;
                    box-shadow: 0 4px 12px rgba(54, 153, 255, 0.25) !important;
                    transform: translateY(-2px);
                }
                
                .vat-option.selected .vat-radio-indicator {
                    background-color: #3699FF !important;
                    border-color: #3699FF !important;
                    opacity: 1 !important;
                    transform: scale(1.1);
                }
                
                .vat-option.selected .vat-radio-indicator i {
                    display: block !important;
                    opacity: 1 !important;
                }
                
                /* SELECTED STATE - Using data attribute for double reliability */
                .vat-option[data-selected="true"] .vat-card {
                    border: 2px solid #3699FF !important;
                    background-color: #F3F6FF !important;
                    box-shadow: 0 4px 12px rgba(54, 153, 255, 0.25) !important;
                    transform: translateY(-2px);
                }
                
                .vat-option[data-selected="true"] .vat-radio-indicator {
                    background-color: #3699FF !important;
                    border-color: #3699FF !important;
                    opacity: 1 !important;
                    transform: scale(1.1);
                }
                
                .vat-option[data-selected="true"] .vat-radio-indicator i {
                    display: block !important;
                    opacity: 1 !important;
                }
                
                /* Force styles with highest specificity */
                label.vat-option.selected .vat-card,
                label.vat-option[data-selected="true"] .vat-card {
                    border: 2px solid #3699FF !important;
                    background: linear-gradient(135deg, #F3F6FF 0%, #E8F2FF 100%) !important;
                    box-shadow: 0 4px 16px rgba(54, 153, 255, 0.3) !important;
                }
                
                label.vat-option.selected .vat-radio-indicator,
                label.vat-option[data-selected="true"] .vat-radio-indicator {
                    background: #3699FF !important;
                    border: 2px solid #3699FF !important;
                    box-shadow: 0 0 0 4px rgba(54, 153, 255, 0.2) !important;
                }
                
                label.vat-option.selected .vat-radio-indicator i,
                label.vat-option[data-selected="true"] .vat-radio-indicator i {
                    display: flex !important;
                    opacity: 1 !important;
                    color: white !important;
                }
                
                .vat-details h6 {
                    line-height: 1.2;
                }
                
                .vat-details p {
                    line-height: 1.1;
                }
                
                .vat-price {
                    margin-top: 2px;
                }
                
                .cursor-pointer {
                    cursor: pointer;
                }
                
                .vat-option {
                    display: block;
                    text-decoration: none;
                }
                
                .vat-option:hover {
                    text-decoration: none;
                }
                
                /* Responsive adjustments */
                @media (max-width: 768px) {
                    .vat-card {
                        min-height: 75px;
                    }
                    
                    .vat-details h6 {
                        font-size: 0.9rem;
                    }
                    
                    .vat-details p {
                        font-size: 0.8rem;
                    }
                }
            </style>

            <script>
                function initializeVatSelection() {
                    console.log('Initializing VAT selection...');
                    
                    // Function to update selection
                    function updateVatSelection(selectedType) {
                        console.log('Updating selection to:', selectedType);
                        
                        // Remove selection from all cards and uncheck radios
                        document.querySelectorAll('.vat-option').forEach(function(element) {
                            element.classList.remove('selected');
                            element.removeAttribute('data-selected');
                            const radio = element.querySelector('input[type="radio"]');
                            if (radio) {
                                radio.checked = false;
                            }
                        });
                        
                        // Add selection to target card
                        const targetCard = document.querySelector('.vat-option[data-vat-type="' + selectedType + '"]');
                        if (targetCard) {
                            targetCard.classList.add('selected');
                            targetCard.setAttribute('data-selected', 'true');
                            console.log('Selection applied to:', selectedType, targetCard);
                            
                            // Check the radio button
                            const radio = targetCard.querySelector('input[type="radio"]');
                            if (radio) {
                                radio.checked = true;
                                // Trigger change event for Livewire
                                radio.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        } else {
                            console.error('Target card not found for:', selectedType);
                        }
                    }
                    
                    // Add click handlers
                    document.querySelectorAll('.vat-option').forEach(function(card) {
                        card.addEventListener('click', function() {
                            const vatType = this.getAttribute('data-vat-type');
                            console.log('Card clicked:', vatType);
                            
                            // Update visual selection immediately
                            updateVatSelection(vatType);
                            
                            // Update Livewire component
                            if (window.livewire && window.Livewire.components && Object.keys(window.Livewire.components).length > 0) {
                                @this.call('updateVatType', vatType);
                            }
                        });
                    });
                    
                    // Get the current VAT type - use a safer approach
                    let currentVatType = 'vat_sale'; // default
                    
                    // Check if there's a pre-selected card from server-side rendering
                    const preSelected = document.querySelector('.vat-option[data-selected="true"]');
                    if (preSelected) {
                        currentVatType = preSelected.getAttribute('data-vat-type');
                        console.log('Found pre-selected VAT type:', currentVatType);
                    } else {
                        // Fallback: check checked radio button
                        const checkedRadio = document.querySelector('input[name="vat_type"]:checked');
                        if (checkedRadio) {
                            currentVatType = checkedRadio.value;
                            console.log('Found checked radio VAT type:', currentVatType);
                        }
                    }
                    
                    console.log('Current VAT type:', currentVatType);
                    
                    // Set initial selection based on current VAT type
                    updateVatSelection(currentVatType);
                }
                
                // Initialize when DOM is ready
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initializeVatSelection);
                } else {
                    initializeVatSelection();
                }
                
                // Also initialize after short delay to ensure everything is loaded
                setTimeout(function() {
                    initializeVatSelection();
                }, 200);
                

            </script>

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
