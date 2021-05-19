{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
    @if(request()->route()->getName() == 'inventories.create' && empty(request()->itemId))
        <div class="col-md-6">
            <select name="item_id" class="form-control searchable-select @error('item_id') is-invalid @enderror" data-placeholder="Select an item." autofocus>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" 
                        @if((isset($inventory->item) && $inventory->item->id == $item->id) 
                            || (request('itemId') && request('itemId') == $item->id)
                            || (session('itemId') && session('itemId') == $item->id))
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
            'warehouseId' => isset($inventory) && $inventory->warehouse_id ? $inventory->warehouse_id : request()->warehouseId]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    @elseif(request()->itemId && App\Models\Item::where('id', request()->itemId)->exists())
        @php $item = App\Models\Item::find(request()->itemId) @endphp
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control rounded text-truncate">{{ $item->name }}</div>
                <input type="hidden" name="item_id" value="{{ $item->id }}">
            </div>
        </div>
    @else
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control rounded text-truncate">{{ $inventory->item->name }}</div>
                <input type="hidden" name="item_id" value="{{ $inventory->item->id }}">
            </div>
        </div>
    @endif
</div>
{{-- Item --}}

{{-- Purchase Price --}}
<div class="form-group row">
    <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Purchase Price:</label>

    <div class="col-md-6">
        <input id="purchase_price" type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ old('purchase_price', $inventory->purchase_price ?? null) }}" placeholder="Purchase Price" required>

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
        <input id="quantity" type="number" step=".01" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventory->quantity ?? null) }}" placeholder="Quantity" required>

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
    @if((request()->route()->getName() == 'inventories.create' && empty(request()->warehouseId)) 
        || request()->route()->getName() == 'inventories.edit' && !$inventory->warehouse)
        <div class="col-md-6">
            <select name="warehouse_id" class="form-control clearable-searchable-select @error('warehouse_id') is-invalid @enderror" data-placeholder="Select a warehouse.">
                <option value=""></option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" 
                        @if((isset($inventory->warehouse) && $inventory->warehouse->id == $warehouse->id) 
                            || (request('warehouseId') && request('warehouseId') == $warehouse->id)
                            || (session('warehouseId') && session('warehouseId') == $warehouse->id))
                            selected="selected" 
                        @endif>
                        {{ ucwords($warehouse->name) }}
                    </option>
                @endforeach
            </select>

            @error('warehouse_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('warehouses.create', ['from' => url()->current(), 
            'itemId' => isset($inventory) && $inventory->item_id ? $inventory->item_id : request()->itemId]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    @elseif(request()->warehouseId && App\Models\Warehouse::where('id', request()->warehouseId)->exists())
        @php $warehouse = App\Models\Warehouse::find(request()->warehouseId) @endphp
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control">{{ $warehouse->name }}</div>
                <input type="hidden" name="warehouse_id" value="{{ $warehouse->id }}">
            </div>
        </div>
    @else
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control">{{ ($inventory && $inventory->warehouse) ? $inventory->warehouse->name : null }}</div>
                <input type="hidden" name="warehouse_id" value="{{ ($inventory && $inventory->warehouse) ? $inventory->warehouse->id : null }}">
            </div>
        </div>
    @endif
</div>
{{-- Warehouse --}}

{{-- Purchase Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Purchase Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker-inventory" name="purchase_date" value="{{ old('purchase_date', isset($inventory) ? date('m/d/Y', strtotime($inventory->purchase_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('purchase_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Purchase Date --}}

{{-- Lot number --}}
<div class="form-group row">
    <label for="lot_number" class="col-md-4 col-form-label text-md-right">Lot Number:</label>

    <div class="col-md-6">
        <input id="lot_number" type="text" class="form-control @error('lot_number') is-invalid @enderror" name="lot_number" value="@isset($lot) {{ $lot->lot_number }} @endisset" placeholder="Lot Number" autofocus>
        <small class="form-text text-muted d-block font-italic">Input the Lot number or Batch number.</small>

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
    <label class="col-md-4 col-form-label text-md-right">Lot Expiration Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker-inventory" name="lot_expiration_date" value="{{ old('purchase_date', isset($lot) ? date('m/d/Y', strtotime($lot->expiration_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('lot_expiration_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Lot expiration date --}}


@push('scripts')
    <script>
         var arrows;
         arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function(){
            $('.datepicker-inventory').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        })
    </script>
@endpush