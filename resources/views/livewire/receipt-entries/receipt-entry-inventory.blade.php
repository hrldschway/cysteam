<div class="row">
    <div class="col-12">
        <div class="d-flex">
            <div class="col-md-6">
                <div class="card card-custom mb-8">
                    <div class="card-header flex-wrap">
                        <div class="card-title">
                            <h3 class="card-label">
                                Add To Inventory
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">
                        <form wire:submit.prevent="saveReceiptEntryInventory">
                            @csrf

                            {{-- Item --}}
                            <div class="form-group row">
                                <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>

                                <div class="col-md-6">
                                    <div class="form-control border-0">
                                        <a href="{{ route('items.show', $item->id) }}" target="_blank">
                                            {{ $item->name_with_brand }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            {{-- Item --}}

                            {{-- Purchase Order --}}
                            <div class="form-group row">
                                <label for="purchase_order_item_id" class="col-md-4 col-form-label text-md-right">
                                    Purchase Order:
                                </label>

                                <div class="col-md-6">
                                    <div class="form-control border-0">
                                        <a href="{{ route('purchaseOrders.show', $receiptEntry->purchaseOrderItem->purchaseOrder->id) }}"
                                            target="_blank">
                                            {{ $receiptEntry->purchaseOrderItem->purchaseOrder->name }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            {{-- Purchase Order --}}

                            {{-- Cost --}}
                            <div class="form-group row">
                                <label for="purchase_price" class="col-md-4 col-form-label text-md-right">
                                    Cost:
                                </label>

                                <div class="col-md-6">
                                    <div class="form-control text-right border-0">
                                        <span class="text-right">
                                            ₱{{ $receiptEntry->cost_per_unit }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            {{-- Cost --}}

                            {{-- Selling Price --}}
                            <div class="form-group row">
                                <label for="sellingPrice" class="col-md-4 col-form-label text-md-right">
                                    Selling Price:
                                </label>

                                <div class="col-md-6">
                                    <input wire:model="sellingPrice" id="sellingPrice" type="text" step=".001"
                                        min="0"
                                        class="form-control text-right @error('sellingPrice') is-invalid @enderror"
                                        name="sellingPrice" placeholder="Selling Price">
                                    <div class="d-flex justify-content-between text-muted text-sm">
                                        <span>
                                            Price with Tax:
                                        </span>
                                        <span>
                                            @money($sellingPriceWithTax ?? 0, 'PHP')
                                        </span>
                                    </div>

                                    @error('sellingPrice')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>
                                                {{ $message }}
                                            </strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Selling Price --}}

                            {{-- Quantity --}}
                            <div class="form-group row">
                                <label for="quantity" class="col-md-4 col-form-label text-md-right">
                                    Quantity:
                                </label>

                                <div class="col-md-6">
                                    <input wire:model="quantity" id="quantity" type="number" step=".001"
                                        min="0" class="form-control @error('quantity') is-invalid @enderror"
                                        name="quantity" placeholder="Quantity">
                                    <i class="text-muted text-sm">
                                        @if ($isLate)
                                            Remaining Quantity:
                                            {{ number_format($receiptEntry->remaining_quantity_without_batch_and_inventory, 2) }}
                                        @else
                                            Remaining Quantity:
                                            {{ number_format($receiptEntry->remaining_quantity, 2) }}
                                        @endif
                                    </i>

                                    @error('quantity')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Quantity --}}

                            {{-- Free Quantity --}}
                            <div class="form-group row">
                                <label for="free_quantity" class="col-md-4 col-form-label text-md-right">
                                    Free Quantity:
                                </label>

                                <div class="col-md-6">
                                    <input wire:model="free_quantity" id="free_quantity" type="number" step=".001"
                                        min="0" name="free_quantity" placeholder="Free Quantity"
                                        class="form-control
                                        @error('free_quantity') is-invalid @enderror">

                                    @error('free_quantity')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Free Quantity --}}

                            {{-- Warehouse --}}
                            <div class="form-group row">
                                <label for="warehouse_id" class="col-md-4 col-form-label text-md-right">
                                    Warehouse:
                                </label>

                                <div wire:ignore class="col-md-6 w-100">
                                    <select name="warehouse_id" id="warehouse_id"
                                        class="form-control w-full @error('warehouse_id') is-invalid @enderror">
                                        <option value=""></option>
                                    </select>

                                    @error('warehouse_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <a href="{{ route('warehouses.index') }}" class="btn-sm btn-light" target="_blank">
                                    <i class="icon-xl la la-plus"></i>
                                </a>
                            </div>
                            {{-- Warehouse --}}

                            {{-- Purchase Date --}}
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label text-md-right">Purchase Date:</label>
                                <div class="col-md-6">
                                    <div class="input-group date">
                                        <input id="purchase_date" wire:model="purchase_date" type="text"
                                            class="form-control datepicker @error('purchase_date') is-invalid @enderror"
                                            name="purchase_date" placeholder="MM/DD/YYYY (e.g., 09/29/2025)" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="la la-calendar-check-o"></i>
                                            </span>
                                        </div>

                                        @error('purchase_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">
                                        Format: MM/DD/YYYY (e.g., {{ now()->format('m/d/Y') }}). 
                                        You can type the date or use the calendar.
                                    </small>
                                </div>
                            </div>
                            {{-- Purchase Date --}}

                            {{-- Received Date --}}
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label text-md-right">
                                    Received Date:
                                </label>
                                <div class="col-md-6">
                                    <div class="input-group date">
                                        <input id="received-date" wire:model="receivedAt" type="text"
                                            class="form-control datepicker @error('receivedAt') is-invalid @enderror"
                                            name="receivedAt" placeholder="MM/DD/YYYY (e.g., 09/29/2025)" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="la la-calendar-check-o"></i>
                                            </span>
                                        </div>

                                        @error('receivedAt')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">
                                        Format: MM/DD/YYYY (e.g., {{ now()->format('m/d/Y') }}).
                                        You can type the date or use the calendar.
                                    </small>
                                </div>
                            </div>
                            {{-- Received Date --}}

                            {{-- Lot number --}}
                            <div class="form-group row">
                                <label for="lot_number" class="col-md-4 col-form-label text-md-right">
                                    Lot Number:
                                </label>

                                <div class="col-md-6">
                                    <input wire:model="lot_number" id="lot_number" type="text"
                                        class="form-control @error('lot_number') is-invalid @enderror"
                                        name="lot_number" placeholder="Lot Number">
                                    <small class="form-text text-muted d-block font-italic">
                                        Input the Lot number or Batch number.
                                    </small>

                                    @error('lot_number')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Lot number --}}

                            {{-- Expiration Date --}}
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label text-md-right">
                                    Expiration Date:
                                </label>

                                <div class="col-md-6">
                                    <div class="input-group date">
                                        <input id="expiration_at" wire:model="expiration_at" type="text"
                                            class="form-control datepicker @error('expiration_at') is-invalid @enderror"
                                            name="expiration_at" placeholder="MM/DD/YYYY (e.g., 09/29/2025)" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="la la-calendar-check-o"></i>
                                            </span>
                                        </div>

                                        @error('expiration_at')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">
                                        Optional. Format: MM/DD/YYYY (e.g., {{ now()->addYear()->format('m/d/Y') }}).
                                        You can type the date or use the calendar.
                                    </small>
                                </div>
                            </div>
                            {{-- Expiration Date --}}

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Add To Draft List
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-custom mb-8">
                    <div class="card-header flex-wrap">
                        <div class="card-title">
                            <h3 class="card-label">
                                Draft List
                            </h3>
                        </div>
                    </div>

                    <!-- Display the status session message. -->
                    @if (session()->has('status'))
                        <div class="ml-9 mt-3 mr-9">
                            <!-- Status alert -->
                            <div class="alert alert-success alert-styled-left alert-dismissible">
                                <button type="button" class="close"
                                    data-dismiss="alert"><span>&times;</span></button>
                                {{ session()->get('status') }}
                            </div>
                            <!-- Status alert -->
                        </div>
                    @endif
                    <!-- Display the status session message. -->

                    <!-- Display the info error message. -->
                    @if (session()->has('error'))
                        <div class="ml-9 mt-3 mr-9">
                            <!-- Info alert -->
                            <div class="alert alert-danger alert-styled-left alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                                {{ session()->get('error') }}
                            </div>
                            <!-- Info alert -->
                        </div>
                    @endif
                    <!-- Display the info error message. -->

                    <div class="card-body">
                        <h5>
                            @if ($isLate)
                                Remaining Quantity: {{ $receiptEntry->remaining_quantity_without_batch }}
                            @else
                                Remaining Quantity: {{ $receiptEntry->remaining_quantity }}
                            @endif
                        </h5>

                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                @if ($receiptEntryInventories->isNotEmpty())
                                    <div class="col-md-12 table-responsive">
                                        <table
                                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Quantity</th>
                                                    <th class="text-center">Lot</th>
                                                    <th class="text-center">Expiration</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($receiptEntryInventories as $inventory)
                                                    <tr>
                                                        <td class="text-center">
                                                            <div class="ml-3">
                                                                <span class="line-height-sm d-block pb-2">
                                                                    {{ $inventory->quantity }}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="ml-3">
                                                                <span class="line-height-sm d-block pb-2">
                                                                    @if ($inventory->lot_number)
                                                                        {{ $inventory->lot_number }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    @if ($inventory->expiration_at)
                                                                        {{ date('F j, Y', strtotime($inventory->expiration_at)) }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="d-inline-flex">
                                                                <button
                                                                    wire:click="removeReceiptEntryInventory({{ $inventory->id }})"
                                                                    class="btn btn-sm btn-clean btn-icon">
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if (method_exists($receiptEntryInventories, 'links'))
                                            <div class="d-flex justify-content-center">
                                                {{ $receiptEntryInventories->withQueryString()->links() }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($freeReceiptEntryInventories->isNotEmpty())
                        <hr>
                        <div class="ml-9 mt-2">
                            <h5>
                                Free Quantity
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-separate no-footer dtr-inline">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">Quantity</th>
                                                    <th class="text-left">Lot</th>
                                                    <th class="text-right">Expiration</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($freeReceiptEntryInventories as $freeInventory)
                                                    <tr>
                                                        <td class="text-left">
                                                            <div class="ml-3">
                                                                <span class="line-height-sm d-block pb-2">
                                                                    {{ $freeInventory->quantity }}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-left">
                                                            <div class="ml-3">
                                                                <span class="line-height-sm d-block pb-2">
                                                                    @if ($freeInventory->lot_number)
                                                                        {{ $freeInventory->lot_number }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="ml-3">
                                                                <span class="line-height-sm d-block pb-2">
                                                                    @if ($freeInventory->expiration_at)
                                                                        {{ date('F j, Y', strtotime($freeInventory->expiration_at)) }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="d-inline-flex">
                                                                <button
                                                                    wire:click="removeReceiptEntryInventory({{ $freeInventory->id }})"
                                                                    class="btn btn-sm btn-clean btn-icon">
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if (method_exists($freeReceiptEntryInventories, 'links'))
                                            <div class="d-flex justify-content-center">
                                                {{ $freeReceiptEntryInventories->withQueryString()->links() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($receiptEntry->has_receipt_entry_inventory_without_batch)
                        <button wire:click="saveReceiptEntryInventories()" class="btn btn-primary m-5"
                            data-toggle="tooltip" title="Save to Inventory">
                            Save to Inventory
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize components
        initializeWarehouseSelect();
        initializeDatepickers();
        setupEventHandlers();
    });

    /**
     * Initialize warehouse select2 component
     */
    function initializeWarehouseSelect() {
        renderWarehouseSelect();

        // Listen for reset events from Livewire component
        window.addEventListener('reset-warehouse-select', event => {
            renderWarehouseSelect(true);
        });
    }

    /**
     * Initialize datepicker components with MM/DD/YYYY format and manual typing
     */
    function initializeDatepickers() {
        const datepickerConfig = {
            todayHighlight: true,
            orientation: "top left",
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            },
            format: 'mm/dd/yyyy', // MM/DD/YYYY format for user input
            autoclose: true,
            clearBtn: true,
            todayBtn: 'linked',
            keyboardNavigation: true,
            forceParse: false // Allow manual typing
        };

        $('.datepicker').datepicker(datepickerConfig);
    }

    /**
     * Setup event handlers for form inputs
     */
    function setupEventHandlers() {
        // Warehouse selection
        $('#warehouse_id').on('change', function(e) {
            @this.set('warehouse_id', e.target.value);
        });

        // Date input handlers with MM/DD/YYYY format validation
        $('#purchase_date').on('changeDate', function(e) {
            const formattedDate = e.format('mm/dd/yyyy');
            @this.set('purchase_date', formattedDate);
        }).on('clearDate', function(e) {
            @this.set('purchase_date', '');
        }).on('keyup', function(e) {
            // Handle manual typing
            const value = $(this).val();
            if (value && isValidDateFormat(value)) {
                @this.set('purchase_date', value);
            }
        });

        $('#received-date').on('changeDate', function(e) {
            const formattedDate = e.format('mm/dd/yyyy');
            @this.set('receivedAt', formattedDate);
        }).on('clearDate', function(e) {
            @this.set('receivedAt', '');
        }).on('keyup', function(e) {
            // Handle manual typing
            const value = $(this).val();
            if (value && isValidDateFormat(value)) {
                @this.set('receivedAt', value);
            }
        });

        $('#expiration_at').on('changeDate', function(e) {
            const formattedDate = e.format('mm/dd/yyyy');
            @this.set('expiration_at', formattedDate);
        }).on('clearDate', function(e) {
            @this.set('expiration_at', '');
        }).on('keyup', function(e) {
            // Handle manual typing
            const value = $(this).val();
            if (value && isValidDateFormat(value)) {
                @this.set('expiration_at', value);
            }
        });
    }

    /**
     * Render warehouse select2 dropdown with AJAX loading
     * @param {boolean} reset - Whether to reset the select options
     */
    function renderWarehouseSelect(reset = false) {
        let warehouseSelect = $('#warehouse_id');

        if (reset) {
            warehouseSelect.empty().trigger('change');
        }

        warehouseSelect.select2({
            placeholder: 'Select a warehouse...',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('receiptEntries.warehouses') }}",
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    return {
                        results: data.results || [],
                        pagination: {
                            more: data.hasMorePages || false
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function(markup) {
                return markup;
            }
        });
    }

    /**
     * Validate MM/DD/YYYY date format
     * @param {string} dateString - Date string to validate
     * @returns {boolean} - True if valid format
     */
    function isValidDateFormat(dateString) {
        // Check MM/DD/YYYY format with regex
        const dateRegex = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
        if (!dateRegex.test(dateString)) {
            return false;
        }

        // Validate actual date
        const parts = dateString.split('/');
        const month = parseInt(parts[0], 10);
        const day = parseInt(parts[1], 10);
        const year = parseInt(parts[2], 10);

        const date = new Date(year, month - 1, day);
        return date.getFullYear() === year &&
            date.getMonth() === month - 1 &&
            date.getDate() === day;
    }
</script>
