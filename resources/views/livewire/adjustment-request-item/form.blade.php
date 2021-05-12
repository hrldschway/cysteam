<div>
    <div class="form-group row">
        <label class="col-md-4 col-form-label text-md-right">Document Type:</label>
        <span class="col-md-6 col-form-label text-right">
            @if ($adjustmentRequest->document_type == 'Credit')
                Credit
            @elseif ($adjustmentRequest->document_type == 'Debit')
                Debit
            @endif
        </span>
    </div>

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
                <i class="text-muted text-sm">Remaining Quantity: {{ round($cartItemQuantity, 2) }}</i>
        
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
            <input wire:model="price" id="price" type="text" class="form-control text-right @error('price') is-invalid @enderror" name="price" placeholder="Price" required >
    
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
            <input id="amount" type="text" class="form-control text-right @error('amount') is-invalid @enderror" name="amount" placeholder="Amount" readonly @if ($adjustmentRequest->document_type == 'Debit') wire:model="totalAmount" @endif>
    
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
@endpush