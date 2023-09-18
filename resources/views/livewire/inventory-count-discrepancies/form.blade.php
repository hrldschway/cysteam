<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Create Inventory Count Discrepancy
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="col-md-12 d-flex px-0">
                <div class="col-md-6 pl-0 pr-4">
                    <div class="mb-4">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Item</label>
                        <div wire:ignore>
                            <select wire:model.lazy="selectedItem" id="item"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('selectedItem')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
        
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Date
                        </label>
            
                        <div class="d-flex flex-col">
                            <div class="input-group date">
                                <input wire:model="date" type="text"
                                    class="form-control datepicker
                                    @error('date') is-invalid @enderror"
                                    autocomplete="off" data-provide="datepicker" data-date-autoclose="true"
                                    data-date-format="mm/dd/yyyy" data-date-today-highlight="true"
                                    onchange="this.dispatchEvent(new InputEvent('input'))" id="date" name="date"
                                    placeholder="Select date.">
        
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
        
                            <span class="form-text text-muted text-sm">
                                @if (Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)->diffInDays(Carbon\Carbon::now()) > 1)
                                    Available Dates:
                                    {{ Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)->addDay()->format('F j, Y') }}
                                    to {{ date('F j, Y') }}.
                                @else
                                    Available Date:
                                    {{ Carbon\Carbon::parse($latestInventoryCountDiscrepancyDate)->addDay()->format('F j, Y') }}
                                @endif
                            </span>
                        </div>
                    </div>
        
                    <div class="mb-8">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Transaction Type</label>
                        <div wire:ignore>
                            <select wire:model="selectedTransactionType" id="transactionType"
                                name="selectedTransactionType"
                                class="form-control 
                                @error('selectedTransactionType') is-invalid @enderror">
                                @foreach ($transactionTypes as $transactionType)
                                    <option value="{{ $transactionType }}">{{ $transactionType }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('selectedTransactionType')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
    
                <div style="border-right: 1px solid #eee"></div>

                <div class="col-md-6 pl-4 pr-0">
                    @if ($selectedItem)
                        <div class="mb-4">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-2">Item Inventory Quantity</label>
                                
                            @php
                                $number = $selectedItemInventoryQuantity;
                                $quantity = ($number == intval($number)) ? number_format($number, 0) : number_format($number, 3);
                            @endphp
            
                            <input type="text" readonly value="{{ $quantity }}"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                        </div>
    
                        <div class="col-md-12 px-0">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th row="50%">Size Name</th>
                                            <th class="text-right">Total Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selectedSizes as $selectedSize)
                                            <tr class="item-wrapper" style="border-bottom: 0">
                                                <td class="align-middle">
                                                    <div class="d-inline-flex flex-column">
                                                        <span>
                                                            {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-right align-middle">
                                                    <a wire:click="decreaseSelectedSize({{ $selectedSize['id'] }})"
                                                        class="btn btn-xs btn-light-success btn-icon mr-2"
                                                        data-element="button" data-item="1">
                                                        <div wire:loading
                                                            wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="spinner-border spinner-border-sm"></i>
                                                        </div>
                                                        <div wire:loading.remove
                                                            wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="ki ki-minus icon-xs"></i>
                                                        </div>
                                                    </a>
                                                    <span class="mr-2 font-weight-bolder">
                                                        <input
                                                            wire:change="manualSelectedSize($event.target.value, {{ $selectedSize['id'] }})"
                                                            wire:model="selectedSizes.{{ $selectedSize['id'] }}.total"
                                                            type="text" style="width: 30px;" class="text-center"
                                                            data-element="input">
                                                    </span>
                                                    <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})"
                                                        class="btn btn-xs btn-light-success btn-icon"
                                                        data-element="button" data-item="1">
                                                        <div wire:loading
                                                            wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="spinner-border spinner-border-sm"></i>
                                                        </div>
                                                        <div wire:loading.remove
                                                            wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="ki ki-plus icon-xs"></i>
                                                        </div>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
        
                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>Piece</span>
                                                </div>
                                            </td>
                                            <td class="text-right align-middle">
                                                <a wire:click="decreaseSelectedSize('piece')"
                                                    class="btn btn-xs btn-light-success btn-icon mr-2"
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove
                                                        wire:target="decreaseSelectedSize('piece')">
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input
                                                        wire:change="manualSelectedSize($event.target.value, 'piece')"
                                                        wire:model="quantityByPiece" type="text"
                                                        style="width: 30px;" class="text-center"
                                                        data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedSize('piece')"
                                                    class="btn btn-xs btn-light-success btn-icon"
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedSize('piece')">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove
                                                        wire:target="increaseSelectedSize('piece')">
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-2">Actual Inventory Quantity</label>
                                
                            @php
                                $number = $actualInventoryQuantity;
                                $actualQuantity = ($number == intval($number)) ? number_format($number, 0) : number_format($number, 3);
                            @endphp
            
                            <input type="text" readonly value="{{ $actualQuantity }}"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                        </div>
                    @endif
                </div>
            </div>
    
            <div class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="$emit('closeModal')" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>
    
                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="save">Creating...</span>
                        </div>
                        <span wire:loading.remove wire:target="save">Create</span>
                    </button>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderItemsSelect();
        renderTransactionTypeSelect();
    });

    function renderItemsSelect() {
        $('#item').select2({
            placeholder: 'Select an item.',
            width: "100%",
            ajax: {
                url: "{{ route('inventoryCountDiscrepancies.items') }}",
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

        $('#item').on('change', function(e) {
            @this.set('selectedItem', e.target.value);
        });
    }

    function renderTransactionTypeSelect() {
        $('#transactionType').select2({
            placeholder: 'Select a transaction type.',
            width: "100%",
        });

        $('#transactionType').on('change', function(e) {
            @this.set('selectedTransactionType', e.target.value);
        });
    }
</script>
