<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if($bookingId) 
                        Edit
                    @else
                        Create
                    @endif
                    Booking
                </h3>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="save">
                    @csrf
                    
                    {{-- Customer --}}
                    <div class="form-group row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select name="customer_id" id="customer_id" class="col-md-12" data-placeholder="Select a customer.">
                                    <option value=""></option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" 
                                            @if((isset($booking) && $booking->customer_id == $customer->id)) selected @endif 
                                            @if(session('customerId') && session('customerId') == $customer->id) selected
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
                            </div>
                            
                            @error('customer_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <a href="{{ route('customers.create', [request()->session()->flash('from', request()->route()->getName())]) }}" class="btn-sm btn-light font-weight-bolder">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
                    {{-- Customer --}}

                    @if(!$useTrucking)
                        <div class="form-group row">
                            <label for="truckingId" class="col-md-4 col-form-label text-md-right">Trucking:</label>

                            <div class="col-md-6">
                                <input wire:model.debounce.500ms="truckingId" type="text" class="form-control 
                                    @error('truckingId') is-invalid @enderror" name="truckingId"
                                    placeholder="Search Trucking ID.">

                                @error('truckingId')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    @if($trucking)
                        <div class="form-group row">
                            <label for="truckingId" class="col-md-4 col-form-label text-md-right">
                                Selected Trucking:
                            </label>

                            <div class="col-md-6">
                                <div class="form-control border-0">
                                    <a href="{{ route('truckings.show', $trucking->id) }}">
                                        {{ $trucking->name }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="offset-4 col-md-6">
                                <label class="checkbox checkbox-outline checkbox-outline-2x checkbox-primary">
                                    <input wire:model="useTrucking" type="checkbox"/>
                                    <span class="mr-1"></span>
                                    Use Trucking?
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#customer_id').select2({
                placeholder: 'Select a customer.',
                width: 'resolve',
                dropdownAutoWidth: true,
            });
        });

        $('#customer_id').on('change', function (e) {
            @this.set('selectedCustomer', e.target.value);
        });
    </script>
@endpush