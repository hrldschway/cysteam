<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if($inventoryCountDiscrepancy) 
                        Edit
                    @else
                        Create
                    @endif
                    Inventory Count Discrepancy
                </h3>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="save">
                    @csrf

                    {{-- Item --}}
                    <div class="form-group row">
                        <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select wire:model="selectedItem" name="selectedItem" id="item"
                                    class="form-control @error('selectedItem') is-invalid @enderror"></select>
                            </div>
                            
                            @error('selectedItem')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Item --}}

                    {{-- Date --}}
                    <div class="form-group row">
                        <label for="date" class="col-md-4 col-form-label text-md-right">Date:</label>
                    
                        <div class="col-md-6">
                            <div class="input-group date">
                                <input 
                                    wire:model="date" type="text" class="form-control datepicker
                                    @error('date') is-invalid @enderror" autocomplete="off"
                                    data-provide="datepicker" data-date-autoclose="true" 
                                    data-date-format="mm/dd/yyyy" data-date-today-highlight="true"                        
                                    onchange="this.dispatchEvent(new InputEvent('input'))"
                                    id="date" name="date" placeholder="Select date."
                                >

                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                                
                                @error('date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <span class="form-text text-muted">
                                @if(Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)
                                    ->diffInDays(Carbon\Carbon::now()) > 1)
                                    Available Dates:
                                    {{ Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)->addDay()
                                        ->format('F j, Y') }} to {{ date('F j, Y') }}.
                                @else
                                    Available Date:
                                    {{ Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)->addDay()
                                        ->format('F j, Y') }}
                                @endif
                            </span>
                        </div>
                    </div>
                    {{-- Date --}}

                    {{-- Transaction Type --}}
                    <div class="form-group row">
                        <label for="item" class="col-md-4 col-form-label text-md-right">Transaction Type:</label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select wire:model="selectedTransactionType" id="transactionType" 
                                    name="selectedTransactionType" class="form-control 
                                    @error('selectedTransactionType') is-invalid @enderror"
                                >
                                    @foreach($transactionTypes as $transactionType)
                                        <option value="{{ $transactionType }}">{{ $transactionType }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            @error('selectedTransactionType')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Transaction Type --}}

                    {{-- Item Inventory Quantity --}}
                    <div class="form-group row">
                        <label for="actualInventoryQuantity" class="col-md-4 col-form-label text-md-right">
                            Item Inventory Quantity:
                        </label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">{{ $selectedItemInventoryQuantity }}</span>
                        </div>
                    </div>
                    {{-- Item Inventory Quantity --}}

                    {{-- Actual Inventory Quantity --}}
                    <div class="form-group row">
                        <label for="actualInventoryQuantity" class="col-md-4 col-form-label text-md-right">
                            Actual Inventory Quantity:
                        </label>

                        <div class="col-md-6">
                            <input wire:model.debounce.500ms="actualInventoryQuantity" type="text"
                                class="form-control text-right @error('actualInventoryQuantity') is-invalid @enderror" 
                                id="actualInventoryQuantity" placeholder="Actual inventory count.">

                            @error('actualInventoryQuantity')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Actual Inventory Quantity --}}
                    
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" @if(!$selectedItem || $errors->isNotEmpty()) disabled @endif>
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderItemsSelect();
            renderTransactionTypeSelect();

            $('#item').on('change', function (e) {
                @this.set('selectedItem', e.target.value);
            });

            $('#transactionType').on('change', function (e) {
                @this.set('selectedTransactionType', e.target.value);
            });
        });

        function renderItemsSelect()
        {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: "100%",
                ajax: {
                    url: "{{ route('inventoryCountDiscrepancies.items') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
        }

        function renderTransactionTypeSelect()
        {
            $('#transactionType').select2({
                placeholder: 'Select a transaction type.',
                width: "100%",
            });
        }
    </script>
@endpush