{{-- Item --}}
    <div class="form-group row">
        <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <select name="item_id" class="form-control searchable-select @error('item_id') is-invalid @enderror" data-placeholder="Select an item." required autofocus>
                <option value=""></option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" 
                        @if((isset($itemIngredient->item) && $itemIngredient->item->id == $item->id) 
                            || (request()->itemId && request()->itemId == $item->id))
                            selected="selected" 
                        @endif>
                        {{ ucwords($item->name) }} @if ($item->brand) - ({{ $item->brand->name ?? "" }}) @endif
                    </option>
                @endforeach
            </select>

            @error('item_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('items.create', ['from' => url()->current(), 
            'ingredientId' => isset($itemIngredient) && $itemIngredient->ingredient_id ? $itemIngredient->ingredient_id : request()->ingredientId]) }}" class="btn-sm btn-light">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
{{-- Item --}}

{{-- Ingredient --}}
    <div class="form-group row">
        <label for="ingredient" class="col-md-4 col-form-label text-md-right">Ingredient:</label>
        <div class="col-md-6">
            <select name="ingredient_id" class="form-control searchable-select @error('ingredient_id') is-invalid @enderror" data-placeholder="Select an ingredient." required autofocus>
                <option value=""></option>
                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" 
                        @if((isset($itemIngredient->ingredient) && $itemIngredient->ingredient->id == $ingredient->id) 
                            || (request()->ingredientId && request()->ingredientId == $ingredient->id))
                            selected="selected" 
                        @endif>
                        {{ ucwords($ingredient->name) }} @if ($ingredient->brand) - ({{ $ingredient->brand->name ?? "" }}) @endif
                    </option>
                @endforeach
            </select>

            @error('ingredient_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('items.create', ['from' => url()->current(), 
            'itemId' => isset($itemIngredient) && $itemIngredient->item_id ? $itemIngredient->item_id : request()->itemId]) }}" class="btn-sm btn-light">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
{{-- Ingredient --}}

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="number" step=".01" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $itemIngredient->quantity ?? null) }}" placeholder="Quantity" required>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>


<div class="form-group row">
    <label for="unit_of_measurement" class="col-md-4 col-form-label text-md-right">Unit Of Measurement:</label>

    <div class="col-md-6">
        <select name="unit_of_measurement" class="form-control clearable-searchable-select @error('unit_of_measurement') is-invalid @enderror" id="unit_of_measurement" data-placeholder="Select the unit of measurement" required>
            <option val=""></option>
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
                <option value="{{ $unitOfMeasurement }}" {{ (isset($itemIngredient) && $itemIngredient->unit_of_measurement == $unitOfMeasurement ? 'selected' : null) }}>{{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} - ({{ ucwords($unitOfMeasurement) }})</option>
            @endforeach
        </select>

        @error('unit_of_measurement')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
