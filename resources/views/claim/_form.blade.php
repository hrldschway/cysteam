{{-- Partner --}}
<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Partner:</label>
    <div class="col-md-6">
        <select id="partner" name="partner_id" class="form-control 
            @error('partner_id') is-invalid @enderror" data-placeholder="Select Partner">
            {{-- @if($partner) --}}
                <option value="" >
                    {{-- {{ $partner->text }} --}}
                </option>
            {{-- @endif --}}
        </select>
        @error('partner_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Partner --}}

<div class="form-group row">
    <label for="claim_type_id" class="col-md-4 col-form-label text-md-right">Claim Type:</label>

    <div class="col-md-6 d-inline">
        <select name="claim_type_id" class="form-control searchable-select @error('claim_type_id') is-invalid @enderror" id="claim_type_id" data-placeholder="Select Claim Type">
            <option val=""></option>
            @foreach ($claimTypes as $claimType)
                <option value="{{ $claimType->id }}" 
                    @if((isset($claim) && $claim->claim_type_id == $claimType->id)
                    || (request()->claimTypeId && request()->claimTypeId == $claimType->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($claimType->title) }}
                </option>
            @endforeach
        </select>

        @error('claim_type_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('claimTypes.create', [request()->from, 
    'claimTypeId' => isset($claim) && $claim->claim_type_id ? $claim->claim_type_id : request()->claimTypeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $claim->amount ?? null) }}" placeholder="Enter amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>