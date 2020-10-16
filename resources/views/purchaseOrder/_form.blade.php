{{-- Customer --}}
<div class="form-group row">
    <label for="customer" class="col-md-4 col-form-label text-md-right">Customer:</label>

    <div class="col-md-6">
        <select name="customer" class="form-control @error('customer') is-invalid @enderror" id="customer">
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ isset($purchaseOrder) && isset($purchaseOrder->customers->first()->id) && $purchaseOrder->customers->first()->id == $customer->id ? 'selected' : null }}>{{ ucwords($customer->name) }}</option>
            @endforeach
        </select>

        @error('customer')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Customer --}}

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