@if (request()->truckingId && App\Models\Trucking::where('id', request()->truckingId)->exists())
    @php $trucking = App\Models\Trucking::find(request()->truckingId) @endphp
    <div class="form-group">
        <label for="trucking_id" class="col-sm-4 col-form-label text-md-right">Trucking:</label>
        <label for="trucking_id" class="col-sm-6 col-form-label pr-7">
            {{ $trucking->name }}
        </label>
        <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
    </div>
@endif
{{-- User --}}
<div class="form-group row">
    <label for="user" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6">
        <select name="user_id" class="form-control searchable-select" data-placeholder="Select a user.">
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ (isset($expense) && $expense->user_id == $user->id ? 'selected' : null) }}>{{ ucwords($user->name) }}</option>
            @endforeach
        </select>

        @error('user_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- User --}}

{{-- Type of Expense --}}
<div class="form-group row">
    <label for="type_of_expense" class="col-md-4 col-form-label text-md-right">Type of Expense:</label>

    <div class="col-md-6">
        <select name="type_of_expense" class="form-control searchable-select" data-placeholder="Select the type of expense.">
            @foreach ($expenseTypes as $expenseType)
                <option value="{{ $expenseType }}" {{ (isset($expense) && $expense->type_of_expense == $expenseType ? 'selected' : null) }}>{{ ucwords($expenseType) }}</option>
            @endforeach
        </select>

        @error('type_of_expense')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Type of Expense --}}

{{-- Supplier --}}
<div class="form-group row">
    <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier_id" class="form-control clearable-searchable-select @error('supplier_id') is-invalid @enderror" data-placeholder="Select supplier.">
            <option value=""></option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" 
                    @if((isset($expense) && $expense->supplier_id == $supplier->id)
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

    <a href="{{ route('suppliers.create', ['from' => url()->current(), 
        'truckingId' => isset($item) && $item->trucking_id ? $item->trucking_id : request()->truckingId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Supplier --}}

{{-- Reference --}}
<div class="form-group row">
    <label for="reference" class="col-md-4 col-form-label text-md-right">Reference:</label>

    <div class="col-md-6">
        <input id="reference" type="text" class="form-control @error('reference') is-invalid @enderror" name="reference" value="{{ old('reference', $expense->reference ?? null) }}" placeholder="Reference" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the expenses reference or Receipt Number.</small>
        @error('reference')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Reference --}}

{{-- Particulars --}}
<div class="form-group row">
    <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>

    <div class="col-md-6">
        <input id="particulars" type="text" class="form-control @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $expense->particulars ?? null) }}" placeholder="Particulars" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the expenses particulars or description.</small>
        @error('particulars')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Particulars --}}
