@extends('layouts.admin')

@section('title', 'Adjustment')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Adjustment</div>

            <div class="card-body">
                <form class="form-adjustment" method="POST" action="{{ route('cart.adjustmentCartItem', [$cart->id, $cartItem->id]) }}">
                    @csrf

                    <div class="form-group row">
                        <label for="state" class="col-md-4 col-form-label text-md-right">Transaction:</label>
                        <div class="col-md-7">
                            <select id="state" name="state" class="form-control" 
                                data-placeholder="Select adjustment type">
                                <option value="Refund">Refund</option>
                                <option value="Bad Order">Bad Order</option>
                            </select>

                            @error('state')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div id="return-to-inventory" class="form-group row return-to-inventory-wrapper" 
                        style="display: none;">
                        <label for="isReturned" class="col-md-4 col-form-label text-md-right">
                            Return to Inventory:
                        </label>
            
                        <div class="col-md-6 checkbox-inline">
                            <label class="checkbox">
                                <input type="hidden" name="is_returned" value="0">
                                <input type="checkbox" id="is_returned" name="is_returned" value="1">
                                <span></span>
                            </label>
                            @error('is_returned')
                                <span class="invalid-feedback ml-4" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- <div class="form-group row">
                        <label for="adjust_quantity" class="col-md-4 col-form-label text-md-right">Adjust Quantity:</label>

                        <div class="col-md-7">
                            <input name="adjust_quantity" type="number" class="form-control @error('adjust_quantity') is-invalid @enderror" value="{{ old('adjust_quantity', $cartItem->quantity) }}" placeholder="Adjust quantity" required>
                            <i class="text-muted text-sm">Type Quantity you want to return. Available Quantity is {{ $cartItem->quantity }}</i>

                            @error('adjust_quantity')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div> --}}

                    @livewire('cart-item-size', [ 'cartItem' => $cartItem ])

                    <div class="form-group row">
                        <label for="notes" class="col-md-4 col-form-label text-md-right">Notes:</label>

                        <div class="col-md-7">
                            <textarea id="notes" placeholder="Enter notes" class="form-control @error('notes') is-invalid @enderror" rows="3" name="notes">{{ old('notes', $stockAdjustment->notes ?? null) }}</textarea>

                            @error('notes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-7 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-adjustment-save"> Save </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('change','#state',function(){
                let state = $(this).val();
                $('#return-to-inventory').hide();
                if(state == "{{ App\Enums\CARTITEMSTATE::BAD_ORDER}}") {
                    $('#return-to-inventory').show();
                }
            });
        });
    </script>

    <script>
        $('.form-adjustment').on('submit', function() {
            $('.btn-adjustment-save').attr('disabled', 'true');
        })
    </script>
@endpush
