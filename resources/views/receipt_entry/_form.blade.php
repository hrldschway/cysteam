<input type="hidden" name="receipt_entry_id" value="{{ $receiptEntry->id }}">

{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6">
        <div class="form-control border-0">
            <a href="{{ route('items.show', $item->id) }}">
                {{ $item->name }}
            </a>
            <input type="hidden" name="item_id" value="{{ $item->id }}">
        </div>
    </div>
</div>
{{-- Item --}}

<div class="form-group row">
    <label for="purchase_order_item_id" class="col-md-4 col-form-label text-md-right">Purchase Order:</label>

    <div class="col-md-6">
        <div class="form-control border-0">
            <a href="{{ route('purchaseOrders.show', $receiptEntry->purchaseOrderItem->purchaseOrder->id) }}">
                {{ $receiptEntry->purchaseOrderItem->purchaseOrder->name }}
            </a>
            <input type="hidden" name="purchase_order_item_id" value="{{ $receiptEntry->purchaseOrderItem->id }}">
        </div>
    </div>
</div>

{{-- Purchase Price --}}
<div class="form-group row">
    <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Purchase Price:</label>

    <div class="col-md-6">
        <div class="form-control text-right border-0">
            <span class="text-right">
                ₱{{ $receiptEntry->cost_per_unit }}
            </span>
            <input type="hidden" name="purchase_price" value="{{ $receiptEntry->cost_per_unit }}">
        </div>
    </div>
</div>
{{-- Purchase Price --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="number" step=".001" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" placeholder="Quantity">
        <i class="text-muted text-sm">Remaining Quantity: {{ abs($receiptEntry->received_quantity - $receiptEntry->purchaseOrderItem->receiptEntryInventories->sum('quantity')) }}</i>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Quantity --}}

{{-- Free Quantity --}}
<div class="form-group row">
    <label for="free_quantity" class="col-md-4 col-form-label text-md-right">Free Quantity:</label>

    <div class="col-md-6">
        <input id="free_quantity" type="number" step=".001" min="0" class="form-control @error('free_quantity') is-invalid @enderror" name="free_quantity" placeholder="Free Quantity">
        {{-- <i class="text-muted text-sm">Remaining Quantity: {{ abs($receiptEntry->received_quantity - $receiptEntry->purchaseOrderItem->receiptEntryInventories->sum('quantity')) }}</i> --}}

        @error('free_quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Free Quantity --}}

{{-- Warehouse --}}
<div class="form-group row">
    <label for="warehouse_id" class="col-md-4 col-form-label text-md-right">Warehouse:</label>
    
    <div class="col-md-6 w-100">
        <select name="warehouse_id" class="form-control w-full clearable-searchable-select @error('warehouse_id') is-invalid @enderror" data-placeholder="Select a warehouse.">
            <option value=""></option>
            @foreach($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}">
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
        'itemId' => isset($receiptEntry) && $receiptEntry->item_id ? $receiptEntry->item_id : request()->itemId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Warehouse --}}

{{-- Purchase Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Purchase Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="purchase_date" value="{{ old('purchase_date', isset($inventory) ? date('m/d/Y', strtotime($inventory->purchase_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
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
        <input id="lot_number" type="text" class="form-control @error('lot_number') is-invalid @enderror" name="lot_number" value="@isset($lot) {{ $lot->lot_number }} @endisset" placeholder="Lot Number">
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
            <input type="text" class="form-control datepicker" name="lot_expiration_date" value="{{ old('purchase_date', isset($lot) ? date('m/d/Y', strtotime($lot->expiration_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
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
                templates: arrows,
                format: 'yy/mm/dd',
            });
        })
    </script>
@endpush