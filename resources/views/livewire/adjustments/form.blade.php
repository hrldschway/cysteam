<div>
    <div wire:ignore class="form-group row">
        <label for="transaction_type" class="col-md-4 col-form-label text-md-right">Transaction Type</label>

        <div class="col-md-6 d-inline">
            <select name="transaction_type" class="form-control @error('transaction_type') is-invalid @enderror" id="transaction_type">
                <option value="">Select Transaction Type</option>
                @foreach ($transactionTypes as $transactionType)
                    <option value="{{ $transactionType }}">
                        {{ $transactionType }}
                    </option>
                @endforeach
            </select>

            @error('transaction_type')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div wire:ignore class="form-group row">
        <label for="partner_type" class="col-md-4 col-form-label text-md-right">Partner Type</label>

        <div class="col-md-6 d-inline">
            <select name="partner_type" class="form-control @error('partner_type') is-invalid @enderror" id="partner_type">
                <option value="">Select Partner Type</option>
                @foreach ($partnerTypes as $partnerType)
                    <option value="{{ $partnerType }}">
                        {{ $partnerType }}
                    </option>
                @endforeach
            </select>

            @error('partner_type')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    {{-- @if (!is_null($selectedTransactionType)) --}}
    <div class="form-group row">
        <label for="transaction_id" class="col-md-4 col-form-label text-md-right">Transaction</label>

        <div class="col-md-6 d-inline">
            <select name="transaction_id" class="form-control @error('transaction_id') is-invalid @enderror" id="transaction_id">
                <option value="">Select Transaction</option>
                @foreach ($transactions as $transaction)
                    <option value="{{ $transaction->id }}">
                         {{-- {{ (isset($customer) && $customer->barangay_id == $barangay->id ? 'selected' : null) }} --}}
                         @if ($selectedTransactionType == 'Cart')
                            {{ $transaction->reference_number }}
                         @elseif ($selectedTransactionType == 'Purchase Order')
                            {{ $transaction->purchase_order_no }}
                         @endif
                    </option>
                @endforeach
            </select>

            @error('transaction_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- @endif --}}

    <div class="form-group row">
        <label for="partner_id" class="col-md-4 col-form-label text-md-right">Partner</label>

        <div class="col-md-6 d-inline">
            <select name="partner_id" class="form-control @error('partner_id') is-invalid @enderror" id="partner_id">
                <option value="">Select Partner</option>
                @foreach ($partners as $partner)
                    <option value="{{ $partner->id }}">
                         {{-- {{ (isset($customer) && $customer->barangay_id == $barangay->id ? 'selected' : null) }} --}}
                         @if ($selectedPartnerType == 'Customer')
                            {{ $partner->company }} 
                            @if (!empty($partner->personnel_name))
                                - ({{ $partner->personnel_name }}) 
                            @elseif (!empty($partner->extension_name))
                                - ({{ $partner->extension_name }})
                            @endif
                            {{-- {{ $partner->reference_number }} --}}
                         @elseif ($selectedPartnerType == 'Supplier')
                            {{ $partner->name }}
                         @endif
                    </option>
                @endforeach
            </select>

            @error('partner_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/searchable-select.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#transaction_type').select2({
                placeholder: 'Select transaction type.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });

            $('#transaction_id').select2({
                placeholder: 'Select transaction.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });

            $('#partner_type').select2({
                placeholder: 'Select partner type.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });

            $('#partner_id').select2({
                placeholder: 'Select partner type.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });
        });

        // $(document).ready(function() {
        //     $('#transaction_id').select2({
        //         placeholder: 'Select transaction.',
        //         width: 'resolve',
        //         allowClear: true,
        //         dropdownAutoWidth: true,
        //         minimumResultsForSearch: 5,
        //     });
        // });

        $('#transaction_type').on('change', function (e) {
            @this.set('selectedTransactionType', e.target.value);
        });

        $('#partner_type').on('change', function (e) {
            @this.set('selectedPartnerType', e.target.value);
        });
    </script>
@endpush