<form method="POST" wire:submit.prevent="save">
    @csrf

    <div class="form-group row">
        <label class="col-md-4 col-form-label text-md-right">Document Type:</label>
        <div class="col-md-6">
            <span class="form-control border-0">{{ $adjustmentRequest->document_type }}</span>
        </div>
    </div>    

    <div class="form-group row">
        <label for="adjustment_state" class="col-md-4 col-form-label text-md-right">
            Adjustment State:
        </label>
        <div class="col-md-6">
            <div wire:ignore>
                <select wire:model="selectedAdjustmentState" id="adjustment_state"
                    class="form-control @error('adjustment_state') is-invalid @enderror">
                    @foreach($adjustmentStates as $adjustmentState)
                        <option value="{{ $adjustmentState }}">
                            {{ $adjustmentState }}
                        </option>
                    @endforeach
                </select>
        
                @error('selectedAdjustmentState')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>

    <div>
        @if($adjustmentRequest->document_type == App\Enums\DocumentType::CREDIT 
            && $selectedAdjustmentState != App\Enums\AdjustmentStateEnum::ADJUSTMENT_PRICE)
            <div class="form-group row return-to-inventory-wrapper">
                <label for="isReturned" class="col-md-4 col-form-label text-md-right">
                    Return to Inventory:
                </label>

                <div class="col-md-6 checkbox-inline">
                    <label class="checkbox">
                        <input wire:model="isReturned" type="checkbox" id="is_returned">
                        <span></span>
                    </label>
                    @error('isReturned')
                        <span class="invalid-feedback ml-4" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @endif
    </div>

    <div class="form-group row">
        <label for="selectedItem" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <div wire:ignore>
                <select wire:model="selectedItem" id="selectedItem" class="form-control 
                    @error('selectedItem') is-invalid @enderror">
                </select>
        
                @error('selectedItem')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>
    
    <div class="form-group row">
        <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>
    
        <div class="col-md-6">
            @if($selectedItem)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th row="3%">Name</th>
                                <th row="1%" class="text-center">UOM</th>
                                <th row="60%" class="text-right">
                                    <span class="mr-8">Quantity</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($adjustmentRequest->document_type == App\Enums\DocumentType::CREDIT
                                && $selectedAdjustmentState == App\Enums\AdjustmentStateEnum::BAD_ORDER)
                                @foreach($sizes as $size)
                                    <tr class="item-wrapper" style="border-bottom: 0">
                                        <td style="width: 30%;" class="align-middle">
                                            <div class="d-inline-flex flex-column">
                                                <span>{{ $size['name'] }}</span>
                                            </div>
                                        </td>
                                        <td style="width: 10%;" class="align-middle text-center">
                                            <div class="d-inline-flex flex-column">
                                                <span>{{ $size['unit_of_measurement'] }}</span>
                                            </div>
                                        </td>
                                        <td style="width: 60%;" class="text-right align-right">
                                            <div class="d-block">
                                                <a wire:click='decreaseSelectedSize("{{ $size['id'] }}")' class="btn btn-xs btn-light-success btn-icon mr-2">
                                                    <div wire:loading wire:target='decreaseSelectedSize("{{ $size['id'] }}")'>
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target='decreaseSelectedSize("{{ $size['id'] }}")'>
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input wire:change='manualSelectedSize($event.target.value, "{{ $size['id'] }}")'
                                                        wire:model="selectedSizes.{{ $size['id'] }}.total" type="text" 
                                                        style="width: 40px;" class="text-center">
                                                </span>
                                                <a wire:click='increaseSelectedSize("{{ $size['id'] }}")' 
                                                    class="btn btn-xs btn-light-success btn-icon" 
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target='increaseSelectedSize("{{ $size['id'] }}")'>
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target='increaseSelectedSize("{{ $size['id'] }}")'>
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </div>
                                            <small class="text-muted">Remaining Quantity: {{ $size['total'] }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            @elseif ($adjustmentRequest->document_type == 'Credit' && $selectedAdjustmentState == App\Enums\AdjustmentStateEnum::ADJUSTMENT_PRICE)
                                @foreach($sizes as $size)
                                    <tr class="item-wrapper" style="border-bottom: 0">
                                        <td style="width: 40%;" class="align-middle">
                                            <div class="d-inline-flex flex-column">
                                                <span>{{ $size['name'] }}</span>
                                            </div>
                                        </td>
                                        <td style="width: 20%;" class="align-middle text-center">
                                            <div class="d-inline-flex flex-column">
                                                <span>{{ $size['unit_of_measurement'] }}</span>
                                            </div>
                                        </td>
                                        <td style="width: 40%;" class="text-center align-right">
                                            <div class="d-block">
                                                <span class="text-muted">{{ $size['total'] }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            @else
                <span class="form-control border-0 text-right text-muted">
                    @if($selectedAdjustmentState == App\Enums\AdjustmentStateEnum::BAD_ORDER)
                        Select an item to determine the remaining quantity.
                    @else
                        Select an item to determine the quantity.
                    @endif
                </span>
            @endif

            @error('quantity')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
    
        <div class="col-md-6">
            @if($selectedItem)
                @if($selectedAdjustmentState == App\Enums\AdjustmentStateEnum::BAD_ORDER)
                    <span class="form-control text-right border-0">₱{{ $price ? $price : '0.00' }}</span>
                @else
                    <input wire:model="price" type="text" class="form-control text-right @error('price') is-invalid @enderror"
                        placeholder="The adjustment price." required>
                @endif
            @else
                <span class="form-control border-0 text-right text-muted">
                @if($adjustmentRequest->document_type == App\Enums\DocumentType::CREDIT
                    && $selectedAdjustmentState != App\Enums\AdjustmentStateEnum::BAD_ORDER)
                    Select an item to determine the maximum adjustment price.
                @elseif($adjustmentRequest->document_type == App\Enums\DocumentType::DEBIT
                    && $selectedAdjustmentState != App\Enums\AdjustmentStateEnum::BAD_ORDER)
                    Select an item to determine the minimum adjustment price.
                @else
                    Select an item to determine the price.
                @endif
                </span>
            @endif
            
            <small id="price" class="form-text text-muted text-right">
                @if($selectedItem && $selectedAdjustmentState)
                    @if($adjustmentRequest->document_type == App\Enums\DocumentType::CREDIT
                        && $selectedAdjustmentState != App\Enums\AdjustmentStateEnum::BAD_ORDER)
                        The maximum adjustment price is ₱{{ $transactionItemPrice }}
                    @elseif($adjustmentRequest->document_type == App\Enums\DocumentType::DEBIT
                        && $selectedAdjustmentState != App\Enums\AdjustmentStateEnum::BAD_ORDER)
                        The minimum adjustment price is ₱{{ $transactionItemPrice }}
                    @endif
                @endif
            </small>
            @error('price')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>
        <div class="col-md-6">
            <textarea wire:model="description" id="description" class="form-control text-right 
                @error('description') is-invalid @enderror" rows="3" name="description"
                placeholder="Enter description">
                {{ old('description', $adjustmentRequestItem->description ?? null) }}
            </textarea>

            @error('description')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
                Create
            </button>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAdjustmentStates();
            renderItems();
        });

        $('#adjustment_state').on('change', function (e) {
            @this.set('selectedAdjustmentState', e.target.value);
            renderItems(e.target.value);
            $('#selectedItem').val(null).trigger("change");
        });

        $('#selectedItem').on('change', function (e) {
            @this.set('selectedItem', e.target.value);
        });
        
        function renderAdjustmentStates() {
            $('#adjustment_state').select2({
                placeholder: 'Select adjustment state.',
                width: '100%',
            });
        }

        function renderItems(adjustmentState = "{{ $selectedAdjustmentState }}") {
            $('#selectedItem').select2({
                placeholder: 'Select an item.',
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('adjustmentRequests.items', [$adjustment->id, $adjustmentRequest->id]) }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                            adjustment_state: adjustmentState,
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
    </script>
@endpush