<div class="form-group row">
    <label for="borrower" class="col-md-4 col-form-label text-md-right">Borrower:</label>
    @if(request()->route()->getName() == 'collaterals.create' && empty(request()->borrowerId))
        <div class="col-md-6">
            <select name="borrower_id" class="form-control searchable-select" id="borrower_id" data-placeholder="Select borrower" required>
                <option value=""></option>
                @foreach ($borrowers as $borrower)
                    <option value="{{ $borrower->id }}" {{ (isset($collateral) && $collateral->borrower_id == $borrower->id ? 'selected' : null) }}>{{ ucwords($borrower->customer->name) }}</option>
                @endforeach
            </select>

            @error('borrower_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

    @elseif(request()->borrowerId && App\Models\Borrower::where('id', request()->borrowerId)->exists())
        @php $borrower = App\Models\Borrower::find(request()->borrowerId) @endphp
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control rounded text-truncate">{{ $borrower->customer->name }}</div>
                <input type="hidden" name="borrower_id" value="{{ $borrower->id }}">
            </div>
        </div>
    @else
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-text form-control rounded text-truncate">{{ $collateral->borrower->customer->name }}</div>
                <input type="hidden" name="borrower_id" value="{{ $collateral->borrower->id }}">
            </div>
        </div>
    @endif
</div>

  <div class="form-group row">
    <label for="gender" class="col-md-4 col-form-label text-md-right">Collateral Type:</label>
  
    <div class="col-md-6">
        <select name="collateral_type_id" class="form-control searchable-select" id="collateral_type_id" data-placeholder="Select collateral type" required>
            <option value=""></option>
            @foreach ($collateralTypes as $collateralType)
                <option value="{{ $collateralType->id }}" {{ (isset($collateral) && $collateral->collateral_type_id == $collateralType->id ? 'selected' : null) }}>{{ ucwords($collateralType->name) }}</option>
            @endforeach
        </select>
  
        @error('collateral_type_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('collateralTypes.index') }}" class="btn-sm btn-light" target="_blank">
        <i class="icon-xl la la-plus"></i>
    </a>
  </div>

  <div class="form-group row">
    <label for="product_name" class="col-md-4 col-form-label text-md-right">Product Name:</label>

    <div class="col-md-6">
        <input id="product_name" type="text" class="form-control @error('product_name') is-invalid @enderror" name="product_name" value="{{ old('product_name', $collateral->product_name ?? null) }}" placeholder="Product Name" required autofocus>

        @error('product_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="value" class="col-md-4 col-form-label text-md-right">Value:</label>

    <div class="col-md-6">
        <input id="value" type="text" class="form-control @error('value') is-invalid @enderror" name="value" value="{{ old('value', $collateral->value ?? null) }}" placeholder="Value" required autofocus>

        @error('value')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="serial_number" class="col-md-4 col-form-label text-md-right">Serial Number:</label>

    <div class="col-md-6">
        <input id="serial_number" type="text" class="form-control @error('serial_number') is-invalid @enderror" name="serial_number" value="{{ old('serial_number', $collateral->serial_number ?? null) }}" placeholder="Serial Number">

        @error('serial_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="model_name" class="col-md-4 col-form-label text-md-right">Model Name:</label>

    <div class="col-md-6">
        <input id="model_name" type="text" class="form-control @error('model_name') is-invalid @enderror" name="model_name" value="{{ old('model_name', $collateral->model_name ?? null) }}" placeholder="Model Name">

        @error('model_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="model_number" class="col-md-4 col-form-label text-md-right">Model Number:</label>

    <div class="col-md-6">
        <input id="model_number" type="text" class="form-control @error('model_number') is-invalid @enderror" name="model_number" value="{{ old('model_number', $collateral->model_number ?? null) }}" placeholder="Model Number">

        @error('model_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
  
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Manufactured Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('manufactured_date') is-invalid @enderror" name="manufactured_date" value="{{ old('manufactured_date', isset($collateral) ? date('m/d/Y', strtotime($collateral->manufactured_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>

            @error('manufactured_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="condition" class="col-md-4 col-form-label text-md-right">Condition:</label>

    <div class="col-md-6">
        <select name="condition" class="form-control searchable-select" id="condition" data-placeholder="Select a pay type.">
            @foreach ($conditions as $condition)
                <option value="{{ $condition }}" {{ (isset($collateral) && $collateral->condition == $condition ? 'selected' : null) }}>{{ ucwords($condition) }}</option>
            @endforeach
        </select>

        @error('condition')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $collateral->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>