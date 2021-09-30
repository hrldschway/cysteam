{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $purchaseRequest->name ?? null) }}" placeholder="Enter name." required autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}


{{-- Supplier --}}
@route('purchaseRequests.create')
    <div class="form-group row">
        <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

        <div class="col-md-6">
            <select name="supplier_id" class="form-control clearable-searchable-select @error('supplier_id') is-invalid @enderror" data-placeholder="Select supplier (OPTIONAL)">
                <option value=""></option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        @if((isset($purchaseRequest) && $purchaseRequest->supplier_id == $supplier->id)
                        || (request()->supplierId && request()->supplierId == $supplier->id))
                        selected="selected"
                        @endif>
                        {{ ucwords($supplier->name) }}
                    </option>
                @endforeach
            </select>

            @error('supplier_id')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('suppliers.create', ['from' => url()->current()]) }}" class="btn-sm btn-light">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
@endroute
{{-- Supplier --}}

{{-- Description --}}
<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $purchaseRequest->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Description --}}

@if ($purchasePlannings->isNotEmpty())
    <div class="form-group row">
        <label for="purchase_planning" class="col-md-4 col-form-label text-md-right">Purchase Planning:</label>

        <div class="col-md-6">
            <select name="purchase_planning_id" class="form-control clearable-searchable-select @error('purchase_planning_id') is-invalid @enderror" id="purchase_planning_id" data-placeholder="Select purchase planning (OPTIONAL)">
                <option value=""></option>
                @foreach ($purchasePlannings as $purchasePlanning)
                    <option value="{{ $purchasePlanning->id }}"
                        @if (isset($purchaseRequest) && $purchaseRequest->purchasePlannings->isNotEmpty() && $purchaseRequest->purchasePlannings()->first()->id == $purchasePlanning->id)
                            selected
                        @endif>
                        {{ $purchasePlanning->description }} ({{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') . ' - ' . Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }})
                    </option>
                @endforeach
            </select>

            @error('module')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div> 
@endif