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