<div>
    @if ($adjustmentRequest->document_type == 'Credit')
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

        @if ($enableReturn == 1)
            <div class="form-group row">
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
    @endif


    <div class="form-group row">
        <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <div wire:ignore>
                <select wire:model="selectedItem" id="item_id" name="item_id" class="form-control @error('item_id') is-invalid @enderror">
                    <option value=""></option>
                    @foreach($items as $item)
                        <option value="{{ $item->item->id }}">
                            {{ $item->item->name }}
                        </option>
                    @endforeach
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
                @if($adjustmentRequest->document_type == 'Debit') border-0 @endif 
                @error('quantity') is-invalid @enderror" name="quantity" placeholder="Quantity" 
                @if ($adjustmentRequest->document_type == 'Debit') readonly @else required @endif>

                @if ($adjustmentRequest->document_type == 'Credit')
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
                @if($isDisabled == 1) border-0 @endif 
                @error('price') is-invalid @enderror" name="price" placeholder="Price"
                @if ($isDisabled == 1) readonly @else required @endif>
    
            @error('price')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
             @enderror
        </div>
    </div>
    
    <div class="form-group row">
        <label for="amount" class="col-md-4 col-form-label text-md-right">Total Amount:</label>
    
        <div class="col-md-6">
            <input id="amount" type="text" class="form-control text-right @error('amount') is-invalid @enderror" name="amount" placeholder="Amount" readonly 
            @if ($adjustmentRequest->document_type == 'Debit' && $price == $vatablePrice || $itemId == null) 
                wire:model="totalAmount" 
            @elseif ($adjustmentRequest->document_type == 'Credit' && $quantity == null)
                wire:model="totalAmount"
            @endif
            >
    
            @error('amount')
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
            $('#item_id').select2({
                placeholder: 'Select an item.',
                width: '100%',
                dropdownAutoWidth: true,
                allowClear: true,
            });
        });

        $('#item_id').on('change', function (e) {
            @this.set('selectedItem', e.target.value);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#adjustment_state').select2({
                placeholder: 'Select adjustment state.',
                width: '100%',
                dropdownAutoWidth: true,
                allowClear: true,
            });
        });

        $('#adjustment_state').on('change', function (e) {
            @this.set('selectedAdjustmentState', e.target.value);
        });
    </script>
@endpush