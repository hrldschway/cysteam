{{-- Waybill --}}
<div class="form-group row">
    <label for="waybill" class="col-md-4 col-form-label text-md-right">Waybill:</label>

    <div class="col-md-6">
        <select name="waybill" class="form-control" id="waybill">
            @foreach ($waybills as $waybill)
                <option value="{{ $waybill->id }}">{{ ucwords($waybill->transaction_number) }} - {{ ucwords($waybill->consignee) }}</option>
            @endforeach
        </select>
    </div>
</div>
{{-- Waybill --}}

{{-- Medicine --}}
<div class="form-group row">
    <label for="medicine" class="col-md-4 col-form-label text-md-right">Medicine:</label>

    <div class="col-md-6">
        <select name="medicine" class="form-control" id="medicine">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" {{ (isset($inventory) && $inventory->medicine_id == $medicine->id ? 'selected' : null) }}>{{ ucwords($medicine->name) }}</option>
            @endforeach
        </select>
    </div>
</div>
{{-- Medicine --}}

{{-- Purchase Price --}}
<div class="form-group row">
    <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Purchase Price:</label>

    <div class="col-md-6">
        <input id="purchase_price" type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ old('purchase_price', $inventory->purchase_price ?? null) }}" placeholder="Purchase Price" required autofocus>
    </div>
</div>
{{-- Purchase Price --}}

{{-- Cost Price --}}
<div class="form-group row">
    <label for="cost_price" class="col-md-4 col-form-label text-md-right">Cost Price:</label>

    <div class="col-md-6">
        <input id="cost_price" type="text" class="form-control @error('cost_price') is-invalid @enderror" name="cost_price" value="{{ old('cost_price', $inventory->cost_price ?? null) }}" placeholder="Cost Price" required autofocus>
    </div>
</div>
{{-- Cost Price --}}

{{-- Item Price --}}
<div class="form-group row">
    <label for="item_price" class="col-md-4 col-form-label text-md-right">Item Price:</label>

    <div class="col-md-6">
        <input id="item_price" type="text" class="form-control @error('item_price') is-invalid @enderror" name="item_price" value="{{ old('item_price', $inventory->item_price ?? null) }}" placeholder="Item Price" required autofocus>
    </div>
</div>
{{-- Item Price --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventory->quantity ?? null) }}" placeholder="Quantity" required autofocus>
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
    </div>
</div>
{{-- Warehouse --}}

{{-- Purchase Date --}}
<div class="form-group row">
    <label for="purchase_date" class="col-md-4 col-form-label text-md-right">Purchase Date:</label>

    <div class="col-md-6">
        <input id="purchase_date" type="date" class="form-control @error('purchase_date') is-invalid @enderror" name="purchase_date" value="{{ old('purchase_date', $inventory->purchase_date ?? date('Y-m-d')) }}" placeholder="Purchase Date" required autofocus>
    </div>
</div>
{{-- Purchase Date --}}

{{-- Inventory State --}}
<div class="form-group row">
    <label for="state" class="col-md-4 col-form-label text-md-right">Inventory State:</label>

    <div class="col-md-6">
        <select name="state" class="form-control" id="state">
                @foreach ($inventoryStates as $inventoryState)
                    <option value="{{ $inventoryState }}" {{ isset($inventory) && $inventory->state == $inventoryState ? 'selected' : null }}>{{ ucwords($inventoryState) }}</option>
                @endforeach
        </select>
    </div>
</div>
{{-- Inventory State --}}
