<div>
    <div class="form-group row">
        <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <select wire:model="selectedItem" id="item_id" name="item_id" class="form-control @error('item_id') is-invalid @enderror" data-placeholder="Select item type." style="max-width: 400px">
                <option value="null">Select Item</option>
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
    
    <div class="form-group row">
        <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>
    
        <div class="col-md-6">
            <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" placeholder="Quantity" required >
    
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
            <input wire:model="price" id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" placeholder="Price" required >
    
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
            <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" placeholder="Amount" readonly>
    
            @error('amount')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
             @enderror
        </div>
    </div>
</div>
