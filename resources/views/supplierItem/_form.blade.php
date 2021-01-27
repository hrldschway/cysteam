{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6 d-inline">
        <select name="item" class="form-control" id="item">
            @forelse ($items as $item)
                @if(session()->get('active'))
                    <option value="{{ $item->id }}" {{ session()->get('active') == $item->id ? 'selected' : null }}>
                        {{ ucwords($item->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $item->id }}" {{ (isset($supplierItem) && $supplierItem->item_id == $item->id ? 'selected' : null) }}>
                    {{ ucwords($item->name) }}
                </option>
            @empty
                <option selected="selected" disabled>No items.</option>
            @endforelse
        </select>

        @error('item_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
            
    <a href="{{ route('items.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Item --}}

<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input type="text" placeholder="Enter price." class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $supplierItem->price ?? null) }}" required/>
        @error('price')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
    <textarea id="remarks" placeholder="Enter remarks." class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks" required>{{ old('remarks', $supplierItem->remarks ?? null) }}</textarea>
    @error('remarks')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>