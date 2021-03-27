{{-- Customer --}}
<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <div class="col-md-6">
        <select name="customer_id" id="customer" class="form-control searchable-select @error('customer_id') is-invalid @enderror" data-placeholder="Select a customer.">
            @foreach($customers as $customer)
            <option value="{{ $customer->id }}" 
                @if((isset($delivery) && $delivery->customer_id == $customer->id)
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
        'userId' => (isset($delivery) && $delivery->delivered_by) ? $delivery->delivered_by : request()->userId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Customer --}}

{{-- Delivered By --}}
<div class="form-group row">
    <label for="delivered_by" class="col-md-4 col-form-label text-md-right">Delivered By:</label>
    <div class="col-md-6">
        <select name="delivered_by" class="form-control clearable-searchable-select @error('delivered_by') is-invalid @enderror" data-placeholder="Select a deliverer.">
            <option value=""></option>
            @foreach($users as $user)
                <option value="{{ $user->id != 1 }}" 
                    @if((isset($delivery) && $delivery->delivered_by == $user->id)
                        || (request('userId') && request('userId') == $user->id))
                        selected="selected"
                    @endif>
                    {{ ucwords($user->name) }}
                </option>
            @endforeach
        </select>

        @error('delivered_by')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customers.create', ['from' => url()->current(),
        'customerId' => (isset($delivery) && $delivery->customer) ? $delivery->customer_id : request()->customerId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Delivered By --}}

{{-- Delivery Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Delivery Date</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="delivered_at" value="{{ old('delivered_at', isset($delivery) && $delivery->delivered_at ? date('m/d/Y', strtotime($delivery->delivered_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('delivered_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Delivery Date --}}

{{-- Contact No. --}}
<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No.:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $delivery->contact_number ?? null) }}" placeholder="Contact No.">

        <div class="form-check mt-2">
            <input class="form-check-input" id="useCustomerContactNo" type="checkbox" name="useCustomerContactNo">
            <label class="form-check-label" for="useCustomerContactNo">
                Use customer contact no?
            </label>
        </div>

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Contact No. --}}

{{-- Address --}}
<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <textarea id="address" placeholder="Address" class="form-control @error('address') is-invalid @enderror" rows="3" name="address">{{ old('address', $delivery->address ?? null) }}</textarea>

        <div class="form-check mt-2">
            <input class="form-check-input" id="useCustomerAddress" type="checkbox" name="useCustomerAddress">
            <label class="form-check-label" for="useCustomerAddress">
                Use customer address?
            </label>
        </div>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Address --}}

{{-- Remarks --}}
<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <textarea id="remarks" placeholder="Remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $delivery->remarks ?? null) }}</textarea>

        @error('remarks')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Remarks --}}

{{-- Is Delivered --}}
@if(request()->route()->getName() == 'deliveries.edit')
<div class="form-group row">
    <div class="col-md-6 offset-md-4">
        <div class="form-check">
            <input type="hidden" name="is_delivered" value="0">
            <input class="form-check-input" id="is_delivered" type="checkbox" name="is_delivered" value="1" @if(old('is_delivered', $item->is_delivered ?? 0)) checked @endif>
            <label class="form-check-label" for="is_delivered">
                Delivered
            </label>
        </div>
    </div>
</div>
@else
<input type="hidden" name="is_delivered" value="0">
@endif
{{-- Is Delivered --}}

{{-- Image Input Field --}}
<div class="form-group row">
    <label for="image" class="col-md-4 col-form-label text-md-right pb-4">Map Sketch Image:</label>

    <div class="col-md-6">
        <input class="form-control-file @error('image') is-invalid @enderror" type="file" name="image" accept="image/*">

        @error('image')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Image Input Field --}}

<script>
$(document).ready(function() {
    getCustomer();

    $('#customer').on('select2:select', function(e) {
        getCustomer();
    });

    $('#useCustomerContactNo').click(function() {
        if($(this).is(":checked")) {
            getCustomer();
        }
        
        if($(this).is(":not(:checked)")) {
            $('#contact_number').val(null);
        }
    });

    $('#useCustomerAddress').click(function(){
        if($(this).is(":checked")){
            getCustomer();
        }
        
        if($(this).is(":not(:checked)")) {
            $('#address').val(null);
        }
    });

    $(document).on('change paste keyup', '#contact_number', function() {
        if($('#contact_number').val() == "{{ isset($delivery) && $delivery->contact_number ? $delivery->contact_number : null }}" && $('#contact_number').val() != '') {
            $('#useCustomerContactNo').prop('checked', true);
        } else {
            $('#useCustomerContactNo').prop('checked', false);
        }
    });

    $(document).on('change paste keyup', '#address', function() {
        if($('#address').val() == "{{ isset($delivery) && $delivery->address ? $delivery->address : null }}" && $('#address').val() != '') {
            $('#useCustomerAddress').prop('checked', true);
        } else {
            $('#useCustomerAddress').prop('checked', false);
        }
    });

    function getCustomer()
    {
        let customer = $('#customer').select2().val();
        $.ajax({
            url:"{{ route('customers.getAttributes') }}",
            method:"GET",
            data:{
                customer: customer,
            },
            success:function(customer) {
                if($('#useCustomerContactNo').is(":checked")) {
                    $('#contact_number').val(customer.contact_number);
                }

                if($('#contact_number').val() == "{{ isset($delivery) && $delivery->contact_number ? $delivery->contact_number : null }}" && $('#contact_number').val() != '') {
                    $('#useCustomerContactNo').prop('checked', true);
                }

                if($('#useCustomerAddress').is(":checked")) {
                    $('#address').val(customer.address);
                }

                if($('#address').val() == "{{ isset($delivery) && $delivery->address ? $delivery->address : null }}" && $('#address').val() != '') {
                    $('#useCustomerAddress').prop('checked', true);
                }
            }
        });
    }
});
</script>