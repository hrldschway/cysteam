{{-- Customer --}}
<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <div class="col-md-6">
        <select name="customer_id" id="customer_id" class="form-control searchable-select @error('customer_id') is-invalid @enderror" data-placeholder="Select a customer.">
            @foreach($customers as $customer)
            <option value="{{ $customer->id }}" 
                @if((isset($booking) && $booking->customer_id == $customer->id)
                        || (request('customerId') && request('customerId') == $customer->id))
                        selected="selected"
                    @endif>
                    {{ ucwords($customer->company) }} ({{ $customer->personnel_name }})
                </option>
            @endforeach
        </select>
        
        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customers.create', ['from' => url()->current(), 
        'userId' => (isset($booking) && $booking->delivered_by) ? $booking->delivered_by : request()->userId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Customer --}}


<script>
    $(document).ready(function() {
        $('#customer_id').select2({
            placeholder: 'Select a customer.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });
    });
</script>