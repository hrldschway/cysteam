{{-- Partner --}}
<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Partner:</label>
    <div class="col-md-6">
        <select id="partner" name="partner_id" class="form-control 
            @error('partner_id') is-invalid @enderror">
            @if($partner)
                <option value="{{ old('partner_id', $partner->id_with_class ?? null) }}" >
                    {{ $partner->text }}
                </option>
            @endif
        </select>
        <small class="form-text text-muted d-block font-italic">
            If the supplier or vendor is not in the list <br> Create Partner: 
            <a href="{{ route('suppliers.create') }}">Supplier</a> or 
            <a href="{{ route('vendors.create') }}">Vendor</a>
        </small>
        @error('partner_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Partner --}}

<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Amount Due:</label>

    <div class="col-md-6">
        <input id="amount" type="text" name="amount" value="{{ old('amount', $accountPayable->amount ?? null) }}" class="form-control 
            @error('amount') is-invalid @enderror" placeholder="Amount Due" required>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Due Date</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" name="due_date_at" readonly  class="form-control datepicker
                @error('due_date_at') is-invalid @enderror" placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('due_date_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="reference" class="col-md-4 col-form-label text-md-right">Reference:</label>

    <div class="col-md-6">
        <textarea id="reference" name="reference" class="form-control @error('reference') is-invalid @enderror" 
            rows="3" placeholder="Enter reference">{{ old('reference', $accountPayable->reference ?? null) }}</textarea>

        @error('reference')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <textarea id="remarks"  name="remarks" class="form-control @error('remarks') is-invalid @enderror" 
            rows="3" placeholder="Enter Remarks">{{ old('remarks', $accountPayable->remarks ?? null) }}</textarea>
        @error('remarks')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderPartners();
        });

        function renderPartners()
        {
            $('#partner').select2({
                placeholder: 'Select a partner.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('accountPayables.partners') }}",
                    delay: 250,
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
        }
    </script>
@endpush