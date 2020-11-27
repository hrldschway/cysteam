{{-- Medicine --}}
<div class="form-group row">
    <label for="medicine" class="col-md-4 col-form-label text-md-right">Medicine:</label>

    <div class="col-md-6 d-inline">
        <select name="medicine_id" class="form-control" id="medicine_id" @if(session()->get('active')) {{ 'disabled' }} @endif>
            @forelse ($medicines as $medicine)
                @if(session()->get('active'))
                    <option value="{{ $medicine->id }}" {{ session()->get('active') == $medicine->id ? 'selected' : null }}>
                        {{ ucwords($medicine->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $medicine->id }}" {{ (isset($supplierItem) && $supplierItem->medicine_id == $medicine->id ? 'selected' : null) }}>
                    {{ ucwords($medicine->name) }}
                </option>
            @empty
                <option selected="selected" disabled>No medicine.</option>
            @endforelse
        </select>

        @if(session()->get('active'))
            <input type="hidden" value="{{ session()->get('active') }}" name="medicine_id">
        @endif

        @error('medicine_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('medicines.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Medicine --}}

{{-- Purchase Price --}}
<div class="form-group row">
    <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Purchase Price:</label>

    <div class="col-md-6">
        <input id="purchase_price" type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ old('purchase_price', $inventory->purchase_price ?? null) }}" placeholder="Purchase Price" required autofocus>

        @error('purchase_price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Purchase Price --}}

{{-- Cost Price --}}
<div class="form-group row">
    <label for="cost_price" class="col-md-4 col-form-label text-md-right">Cost Price:</label>

    <div class="col-md-6">
        <input id="cost_price" type="text" class="form-control @error('cost_price') is-invalid @enderror" name="cost_price" value="{{ old('cost_price', $inventory->cost_price ?? null) }}" placeholder="Cost Price" required autofocus>

        @error('cost_price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Cost Price --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventory->quantity ?? null) }}" placeholder="Quantity" required autofocus>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Quantity --}}

{{-- Trade Type --}}
<div class="form-group row">
    <label for="trade_type" class="col-md-4 col-form-label text-md-right">Trade Type:</label>

    <div class="col-md-6">
        <select name="trade_type" class="form-control" id="trade_type">
            @foreach ($tradeTypes as $tradeType)
                <option value="{{ $tradeType }}" {{ (isset($inventory) && $inventory->trade_type == $tradeType ? 'selected' : null) }}>{{ ucwords($tradeType) }}</option>
            @endforeach
        </select>

        @error('trade_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Trade Type --}}

{{-- Warehouse --}}
<div class="form-group row">
    <label for="warehouse" class="col-md-4 col-form-label text-md-right">Warehouse:</label>

    <div class="col-md-6">
        <select name="warehouse" class="form-control" id="warehouse">
                @foreach ($wareHouses as $wareHouse)
                    <option value="{{ $wareHouse }}" {{ (isset($inventory) && $inventory->warehouse == $wareHouse ? 'selected' : null) }}>{{ ucwords($wareHouse) }}</option>
                @endforeach
        </select>

        @error('warehouse')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Warehouse --}}

{{-- Purchase Date --}}
<div class="form-group row">
    <label for="purchase_date" class="col-md-4 col-form-label text-md-right">Purchase Date:</label>

    <div class="col-md-6">
        <input id="purchase_date" type="date" class="form-control @error('purchase_date') is-invalid @enderror" name="purchase_date" value="{{ old('purchase_date', $inventory->purchase_date ?? date('Y-m-d')) }}" placeholder="Purchase Date" required autofocus>

        @error('purchase_date')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Purchase Date --}}

{{-- Inventory State --}}
<div class="form-group row">
    <label for="state" class="col-md-4 col-form-label text-md-right">Inventory State:</label>

    <div class="col-md-6">
        <select name="state" class="form-control" id="state">
                @foreach ($inventoryStates as $inventoryState)

                    @if($inventoryState == 'Published')
                        <option value="{{ $inventoryState }}" selected="selected">{{ ucwords($inventoryState) }}</option>
                        @continue
                    @endif

                    <option value="{{ $inventoryState }}" {{ isset($inventory) && $inventory->state == $inventoryState ? 'selected' : null }}>{{ ucwords($inventoryState) }}</option>
                @endforeach
        </select>

        @error('state')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Inventory State --}}
