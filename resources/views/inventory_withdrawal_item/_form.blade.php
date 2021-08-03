<div class="form-group row">
    <label for="inventory_withdrawal_id" class="col-md-4 col-form-label text-md-right">
        Inventory Withdrawal:
    </label>
    <label for="inventory_withdrawal_id" class="col-md-6 col-form-label pr-7">
        {{ $inventoryWithdrawal->description }}
    </label>
    <input type="hidden" name="inventory_withdrawal_id" value="{{ $inventoryWithdrawal->id }}">
</div>

<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    
    <div class="col-md-6">
        <select name="item_id" class="form-control searchable-select @error('item_id') is-invalid @enderror" data-placeholder="Select an item." required autofocus>
            <option value=""></option>
            @foreach($items as $item)
                <option value="{{ $item->id }}" 
                    @if((isset($inventoryWithdrawalItem->item) && $inventoryWithdrawalItem->item->id == $item->id) 
                        || (request()->itemId && request()->itemId == $item->id))
                        selected="selected" 
                    @endif>
                    {{ ucwords($item->name) }} @if ($item->brand) - ({{ $item->brand->name ?? "" }}) @endif - (Quantity:  {{ $item->inventories->sum('quantity') }} pcs.)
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
        <input id="quantity" type="number" step=".01" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventoryWithdrawalItem->quantity ?? null) }}" placeholder="Quantity" required>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
