{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
    <div class="col-md-6">
        <select name="item_id" class="form-control jquery-select2-customer" id="item_id" @if(Session::has('fromModelId')) {{ 'disabled' }} @endif>
            @forelse ($items as $item)
                @if(Session::has('fromModelId'))
                    <option value="{{ $item->id }}" {{ Session::get('fromModelId') == $item->id ? 'selected' : null }}>
                        {{ ucwords($item->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $item->id }}" {{ (isset($inventory) && $inventory->item_id == $item->id ? 'selected' : null) }} @if(session('itemId') && session('itemId') == $item->id) selected @endif @if(request('itemId') && request('itemId') == $item->id) selected @endif>
                    {{ ucwords($item->name) }} @if ($item->brand) - ({{ $item->brand->name ?? "" }}) @endif
                </option>
            @empty
                <option selected="selected" disabled>No item.</option>
            @endforelse
        </select>

        @if(Session::has('fromModelId'))
            <input type="hidden" name="item_id" value="{{ Session::get('fromModelId') }}">
        @endif

        @error('item_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    @if(!Session::has('fromModelId'))
        <a href="{{ route('items.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    @endif
</div>
{{-- Item --}}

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

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="number" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventory->quantity ?? null) }}" placeholder="Quantity" required autofocus>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Quantity --}}

{{-- Trade Type --}}
{{-- <div class="form-group row">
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
</div> --}}
{{-- Trade Type --}}

{{-- Warehouse --}}
<div class="form-group row">
    <label for="warehouse_id" class="col-md-4 col-form-label text-md-right">Warehouse:</label>

    <div class="col-md-6 d-inline">
        <select name="warehouse_id" class="form-control" id="warehouse_id" @if(session()->get('active')) {{ 'disabled' }} @endif>
            <option value="">
                No Selected Warehouse
            </option>
            @forelse ($warehouses as $warehouse)
                @if(session()->get('active'))
                    <option value="{{ $warehouse->id }}" {{ session()->get('active') == $warehouse->id ? 'selected' : null }}>
                        {{ ucwords($warehouse->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $warehouse->id }}" {{ (isset($inventory) && $inventory->warehouse->id == $warehouse->id ? 'selected' : null) }}>
                    {{ ucwords($warehouse->name) }}
                </option>
            @empty
                <option selected="selected" disabled>No Warehouse.</option>
            @endforelse
        </select>

        @if(session()->get('active'))
            <input type="hidden" value="{{ session()->get('active') }}" name="warehouse_id">
        @endif

        @error('warehouse_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('warehouses.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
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

{{-- Lot number --}}
<div class="form-group row">
    <label for="lot_number" class="col-md-4 col-form-label text-md-right">Lot Number:</label>

    <div class="col-md-6">
        <input id="lot_number" type="text" class="form-control @error('lot_number') is-invalid @enderror" name="lot_number" value="@isset($lot) {{ $lot->lot_number }} @endisset" placeholder="Lot Number" autofocus>

        @error('lot_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Lot number --}}

{{-- Lot expiration date --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Lot Expiration Date:</label>
    <div class="col-md-6">
        <input id="lot_expiration_date" type="date" class="form-control @error('lot_expiration_date') is-invalid @enderror" name="lot_expiration_date" value="{{ old('lot_expiration_date', $lot->expiration_date ?? date('Y-m-d')) }}" placeholder="Lot Expiration Date:" autofocus>

        @error('lot_expiration_date')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Lot expiration date --}}
