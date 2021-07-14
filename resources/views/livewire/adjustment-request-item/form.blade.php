<div>
        <div class="form-group row">
            <label for="adjustment_state" class="col-md-4 col-form-label text-md-right">Adjustment State:</label>
            <div class="col-md-6">
                <div wire:ignore>
                    <select wire:model="selectedAdjustmentState" id="adjustment_state" name="adjustment_state" class="form-control @error('adjustment_state') is-invalid @enderror">
                        <option value=""></option>
                        @foreach($adjustmentStates as $adjustmentState)
                            <option value="{{ $adjustmentState }}">
                                {{ $adjustmentState }}
                            </option>
                        @endforeach
                    </select>
            
                    @error('adjustment_state')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>
    @if ($adjustmentRequest->document_type == 'Credit' && $selectedAdjustmentState !== "Adjustment Price")
        <div class="form-group row return-to-inventory-wrapper">
            <label for="isReturned" class="col-md-4 col-form-label text-md-right">Return to Inventory:</label>

            <div class="col-md-6 checkbox-inline">
                <label class="checkbox">
                    <input type="hidden" name="is_returned" value="0">
                    <input type="checkbox" id="is_returned" name="is_returned" value="1">
                    <span></span>
                </label>
                @error('is_returned')
                    <span class="invalid-feedback ml-4" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif


    <div class="form-group row">
        <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <div wire:ignore>
                <select wire:model="selectedItem" id="item_id" name="item_id" class="form-control @error('item_id') is-invalid @enderror">
                    <option value=""></option>
                </select>
        
                @error('item_id')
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
            <input wire:model="quantity" id="quantity" type="text" class="form-control text-right
                @if($adjustmentRequest->document_type == 'Debit' || $selectedAdjustmentState == 'Adjustment Price') border-0 @endif 
                @error('quantity') is-invalid @enderror" name="quantity" placeholder="Quantity" 
                @if ($adjustmentRequest->document_type == 'Debit' || $selectedAdjustmentState == 'Adjustment Price') readonly @else required @endif>

                @if ($adjustmentRequest->document_type == 'Credit' && $selectedAdjustmentState != 'Adjustment Price')
                    <i class="text-muted text-sm">Remaining Quantity: {{ round($cartItemQuantity, 2) }}</i>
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
            <input wire:model="price" id="price" type="text" class="form-control text-right
                @if ($selectedAdjustmentState == 'Bad Order') border-0 @endif 
                @error('price') is-invalid @enderror" name="price" placeholder="Price"
                @if ($selectedAdjustmentState == 'Bad Order') readonly @else 
                required @endif>
    
            @error('price')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
             @enderror
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderAdjustmentStates();
            renderItems();
        });

        $('#adjustment_state').on('change', function (e) {
            @this.set('selectedAdjustmentState', e.target.value);
        });

        $('#item_id').on('change', function (e) {
            @this.set('selectedItem', e.target.value);
        });
        
        function renderAdjustmentStates() {
            $('#adjustment_state').select2({
                placeholder: 'Select adjustment state.',
                width: '100%',
            });
        }

        function renderItems() {
            $('#item_id').select2({
                placeholder: 'Select an item.',
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('adjustmentRequests.items', [$adjustment->id, $adjustmentRequest->id]) }}",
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
    </script>
@endpush