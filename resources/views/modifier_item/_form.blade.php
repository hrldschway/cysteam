<div class="form-group">
    <label for="expense_id" class="col-sm-4 col-form-label text-md-right">Modifier:</label>
    <label for="expense_id" class="col-sm-6 col-form-label pr-7">
        {{ $modifier->name }}
    </label>
    <input type="hidden" name="modifier_id" value="{{ $modifier->id }}">
</div>

<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6">
        @if (isset($modifierItem))
            <input type="text" class="form-control border-0" value="{{ $modifierItem->item->name_with_brand }}" title="{{ $modifierItem->item->name_with_brand }}" disabled>
            <input type="hidden" name="item_id" value="{{ $modifierItem->item->id }}">
        @else
            <select name="item_id" class="form-control searchable-select">
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" {{ (isset($modifierItem) && $modifierItem->item_id == $item->id ? 'selected' : null) }}>{{ ucwords($item->name_with_brand) }}</option>
                @endforeach
            </select>
        @endif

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
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', trimTrailingZeroes($modifierItem->quantity ?? null)) }}" placeholder="Quantity" required autofocus>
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
        <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', trimTrailingZeroes($modifierItem->price ?? null)) }}" placeholder="Price" required autofocus>

        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>