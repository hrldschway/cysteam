{{-- Partner --}}
<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Partner:</label>
    <div class="col-md-6">
        <div wire:ignore>
            <select wire:model="partner_id" id="partner" name="partner_id"
                value="{{ old('partner_id', $claim->partner_id ?? null) }}"></select>
        </div>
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
        <select name="claim_type_id" class="form-control searchable-select @error('claim_type_id') is-invalid @enderror" id="claim_type_id" data-placeholder="Select Claim Type" required autofocus>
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

    <a href="{{ route('claimTypes.create', ['from' => isset($claim) && $claim ? route('claims.edit', $claim->id) : route('claims.create')]) }}" class="btn-sm btn-light">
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

@push('scripts')
    <script>
        $(document).ready(function() {
            renderPartnersSelect();
        });

        function renderPartnersSelect()
        {
            $('#partner').select2({
                placeholder: 'Select partner.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('claims.getPartners') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if ("{{ isset($claim) && $claim->partner_type == App\Models\Supplier::class ? $selectedPartner = App\Models\Supplier::find(isset($claim) && $claim->partner_id ? $claim->partner_id : request()->partnerId) : $selectedPartner = App\Models\Customer::find(isset($claim) && $claim->partner_id ? $claim->partner_id : request()->partnerId) }}") {
                  let $selected = $("<option selected='selected'></option>")
                  .val("{{ object_get($selectedPartner, 'id', null) }}")
                  .text("{{ object_get($selectedPartner, 'name', null) }}");
                  $("#partner").append($selected).trigger('change');
            }
        }
    </script>
@endpush
