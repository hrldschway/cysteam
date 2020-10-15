
<div class="card-body">
    {{-- Name --}}
    <div class="form-group">
        <label>Name <span class="text-danger">*</span></label>
        <input type="text" placeholder="Enter name." class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $purchaseOrder->name ?? null) }}" required/>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    {{-- Name --}}

    {{-- Description --}}
    <div class="form-group">
        <label for="description">Description <span class="text-danger">*</span></label>

        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description" required>{{ old('description', $purchaseOrder->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    {{-- Description --}}

    {{-- Purchase Order State --}}
    <div class="form-group">
        <label for="state">Purchase Order State:</label>

        <select name="state" class="form-control" id="state">
                @foreach ($purchaseOrderStates as $purchaseOrderState)

                    @if($purchaseOrderState == 'Pending')
                        <option value="{{ $purchaseOrderState }}" selected="selected">{{ ucwords($purchaseOrderState) }}</option>
                        @continue
                    @endif

                    <option value="{{ $purchaseOrderState }}" {{ isset($inventory) && $purchaseOrder->state == $purchaseOrderState ? 'selected' : null }}>{{ ucwords($purchaseOrderState) }}</option>
                @endforeach
        </select>

        @error('state')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    {{-- Purchase Order State --}}
</div>
