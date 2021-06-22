<div>
    @foreach($cartItem->sizes as $size)
        <div class="form-group row size-wrapper">
            <label for="adjust_quantity" class="col-md-4 col-form-label text-md-right">{{ $size->name }}:</label>
            <div class="col-md-7">
                <input type="hidden" class="availableQty" value="{{ $size->pivot->total }}" />
                <input type="hidden" name="sizes[]" class="size_id" value="{{ $size->pivot->id}}" />
                <input name="adjust_size_quantity[]" type="number" class="form-control adjust_quantity" value="" placeholder="Type number of quantity you want to return" />
                <i class="text-muted text-sm">Available Quantity is {{ $size->pivot->total }}</i>

                <span class="invalid-feedback" role="alert" style="display:none">
                    <strong class="invalid-message"></strong>
                </span>
            </div>
        </div>
    @endforeach 

    @if ($cartItem->quantity_by_piece)
        <div class="form-group row size-wrapper">
            <label for="adjust_pcs_quantity" class="col-md-4 col-form-label text-md-right">PCs:</label>

            <div class="col-md-7">
                <input type="hidden" name="quantity" class="availableQty" value="{{ $cartItem->quantity_by_piece }}" />
                <input name="adjust_pcs_quantity" type="number" class="form-control adjust_quantity" value="" placeholder="Type number of quantity you want to return" />
                <i class="text-muted text-sm">Available Quantity is {{ $cartItem->quantity_by_piece }}</i>

                <span class="invalid-feedback" role="alert" style="display:none">
                    <strong class="invalid-message"></strong>
                </span>
            </div>
        </div>
    @endif
</div>


@push('scripts')
    <script>
        $(function(){
           $('.adjust_quantity').on('input', function(){
                let _this = $(this);
                let refundQty = parseFloat(_this.val());
                let availableQty = parseFloat(_this.parents('.size-wrapper').find('.availableQty').val());
                if (refundQty > availableQty) {
                    _this.attr('disabled', 'disabled');
                    _this.parents('.size-wrapper').find('.invalid-feedback').show();
                    _this.parents('.size-wrapper').find('.invalid-message').html("invalid value");
                    _this.addClass('is-invalid');

                    setTimeout(function(){
                        _this.val("").removeAttr('disabled');
                    }, 500);
                }else{
                    _this.removeClass('is-invalid');
                    _this.parents('.size-wrapper').find('.invalid-feedback').hide();
                }
           })
        });
    </script>
@endpush