{{-- Customer --}}
<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <div class="col-md-6">
        <select name="customer_id" id="customer_id" class="jquery-select2-customer col-md-12" data-placeholder="Select a customer.">
            @foreach($customers as $customer)
            {{-- <option value="{{ $customer->id }}" 
                @if((isset($booking) && $booking->customer_id == $customer->id)) selected @endif 
                @if(session('customerId') && session('customerId') == $customer->id) selected
                    @endif>
                    {{ ucwords($customer->company) }}
                    @if(env('DISTRIBUTOR_POS') == 1)
                        ({{ $customer->extension_name }})
                    @else
                        ({{ $customer->personnel_name }})
                    @endif
                </option> --}}
                <option value="{{ $customer->id }}" 
                    @if((isset($booking) && $booking->customer_id == $customer->id)
                    || (request()->customerId && request()->customerId == $customer->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($customer->company) }}
                    @if(env('DISTRIBUTOR_POS') == 1)
                        ({{ $customer->extension_name }})
                    @else
                        ({{ $customer->personnel_name }})
                    @endif
                </option>
            @endforeach
        </select>

        <a href="{{ route('customers.create', ['from' => url()->current(), 
            'customerId' => isset($booking) && $booking->customer_id ? $booking->customer_id : request()->customerId]) }}" class="btn-sm btn-light ">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
</div>
@error('customer_id')
    <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
    </span>
@enderror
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