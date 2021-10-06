{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="form-control border-0">
                <a href="{{ route('items.show', $itemVariant->item_id) }}" target="_blank">
                    {{ $itemVariant->item->name }}
                </a>
            </div>
        </div>
    </div>
</div>
{{-- Item --}}

{{-- Item Variant --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item Variant:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="form-control border-0">
                <a href="{{ route('variants.show', $itemVariant->variant_id) }}" target="_blank">
                    {{ $itemVariant->variant->name }}
                </a>
            </div>
        </div>
    </div>
</div>
{{-- Item Variant --}}

{{-- Ingredient --}}
<div class="form-group row">
    <label for="ingredient" class="col-md-4 col-form-label text-md-right">
        Ingredient:
    </label>
    <div class="col-md-6">
        @if (!isset($itemIngredient))
            <select name="ingredient_id" class="form-control searchable-select @error('ingredient_id')
                is-invalid @enderror" data-placeholder="Select an ingredient." required autofocus>
                <option value=""></option>
                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" @if((isset($itemIngredient->ingredient) &&
                        $itemIngredient->ingredient->id == $ingredient->id)
                        || (request()->ingredientId && request()->ingredientId == $ingredient->id))
                        selected="selected"
                        @endif>
                        {{ ucwords($ingredient->name) }} @if ($ingredient->brand) - ({{ $ingredient->brand->name ?? "" }})
                        @endif
                    </option>
                @endforeach
            </select>

            @error('ingredient_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        @else
            <div class="input-group">
                <div class="form-control border-0">
                    <a href="{{ route('items.show', $itemIngredient->ingredient_id) }}">
                        {{ $itemIngredient->ingredient->name }}
                    </a>
                </div>
                <input type="hidden" name="ingredient_id" value="{{ $itemIngredient->ingredient_id }}">
            </div>
        @endif
    </div>
</div>
{{-- Ingredient --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">
        Quantity:
    </label>

    <div class="col-md-6">
        <input id="quantity" type="number" step=".001" min="0" class="form-control text-right @error('quantity')
            is-invalid @enderror" name="quantity" value="{{ old('quantity', $itemIngredient->quantity ?? null) }}"
            placeholder="Quantity" required>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Quantity --}}

{{-- Cost --}}
<div class="form-group row">
    <label for="cost" class="col-md-4 col-form-label text-md-right">
        Cost:
    </label>

    <div class="col-md-6">
        <input id="cost" type="text" class="form-control text-right @error('cost') is-invalid @enderror"
            name="cost" value="{{ old('cost', $itemIngredient->cost ?? null) }}" placeholder="Cost">

        @error('cost')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Cost --}}

{{-- Unit Of Measurement --}}
<div class="form-group row">
    <label for="unit_of_measurement" class="col-md-4 col-form-label text-md-right">
        Unit Of Measurement:
    </label>

    <div class="col-md-6">
        <select name="unit_of_measurement" class="form-control clearable-searchable-select
            @error('unit_of_measurement') is-invalid @enderror" id="unit_of_measurement"
            data-placeholder="Select the unit of measurement" required>
            <option val=""></option>
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
            <option value="{{ $unitOfMeasurement }}"
                {{ (isset($itemIngredient) && $itemIngredient->unit_of_measurement == $unitOfMeasurement ? 'selected' : null) }}>
                {{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} -
                ({{ ucwords($unitOfMeasurement) }})</option>
            @endforeach
        </select>

        @error('unit_of_measurement')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Unit Of Measurement --}}
