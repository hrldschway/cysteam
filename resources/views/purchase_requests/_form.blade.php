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
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description" required>{{ old('description', $purchaseRequest->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Description --}}

{{-- State --}}
@if(request()->route()->getName() == 'purchaseRequests.create')
    <input type="hidden" name="state" value="In Progress" />
@else
    <div class="form-group row">
        <label for="state" class="col-md-4 col-form-label text-md-right">State:</label>

        <div class="col-md-6">
            <select name="state" class="form-control" id="state">
                @foreach ($purchaseRequestStates as $purchaseRequestState)
                    <option value="{{ $purchaseRequestState }}" 
                        {{ isset($purchaseRequest) && $purchaseRequest->state == $purchaseRequestState ? 'selected' : null }}
                    >
                        {{ ucwords($purchaseRequestState) }}
                    </option>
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