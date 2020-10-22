{{-- Supplier --}}
<div class="form-group row">
    <label for="supplier" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier" class="form-control @error('supplier') is-invalid @enderror" id="supplier">
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ isset($purchaseOrder) && isset($purchaseOrder->suppliers->first()->id) && $purchaseOrder->suppliers->first()->id == $supplier->id ? 'selected' : null }}>{{ ucwords($supplier->name) }}</option>
            @endforeach
        </select>

        @error('supplier')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Supplier --}}

{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $purchaseOrder->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Description --}}
<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description" required>{{ old('description', $purchaseOrder->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Description --}}

{{-- State --}}
@if(request()->route()->getName() == 'purchaseOrders.create')
    <input type="hidden" name="state" value="Pending" />
@else
    <div class="form-group row">
        <label for="state" class="col-md-4 col-form-label text-md-right">State:</label>

        <div class="col-md-6">
            <select name="state" class="form-control" id="state">
                @foreach ($purchaseOrderStates as $purchaseOrderState)

                    @if($purchaseOrderState == 'Pending')
                        <option value="{{ $purchaseOrderState }}" selected="selected">{{ ucwords($purchaseOrderState) }}</option>
                        @continue
                    @endif

                    <option value="{{ $purchaseOrderState }}" {{ isset($purchaseOrder) && $purchaseOrder->state == $purchaseOrderState ? 'selected' : null }}>{{ ucwords($purchaseOrderState) }}</option>
                @endforeach
            </select>

            @error('state')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@endif
{{-- State --}}