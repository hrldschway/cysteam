<div id="suppliers">
    <div class="form-group row">
        <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier with Price:</label>

        <div class="col-md-6">
            <select name="supplier_id" class="form-control" id="supplier">
                @if(isset($suppliers))
                    @forelse ($suppliers as $supplier)
                        <option value="{{ $supplier['supplier']['id'] }}" {{ (isset($purchaseRequestItem) && $purchaseRequestItem->supplier_id == $supplier['supplier']['id'] ? 'selected' : null) }}>
                            {{ ucwords($supplier['supplier']['name']) }} - {{ $supplier['price'] }}
                            @php $price = $supplier['price'] @endphp
                        </option>
                    @empty
                        <option value="0" disabled selected>No supplier found.</option>
                    @endforelse
                @else
                    <option value="0" disabled selected>No supplier found.</option>
                @endif
            </select>
            @error('supplier_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#supplier').select2({
            placeholder: 'Select a supplier.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });
    });

    discountRate();

    $('#supplier').on('select2:select', function(e) {
        discountRate();
    });

    function discountRate() {
        $.ajax({
            url:"{{ route('supplierItems.discountRate') }}",
            method:"GET",
            data:{
                item: $('#item').select2().val(),
                supplier: $('#supplier').select2().val(),
                purchaseRequestItem: $('#purchaseRequestItem').val()
            },
            success:function(data) {
                let price = $('#supplier option:selected').text().trim().split(" ").pop().replace(',', '');
                let discount = +(price * data / 100).toFixed(2);
                let discountedPrice = +(price - discount).toFixed(2);

                $('#discount_rate').val(data);
                $('#discount').val(discount);
                $('#discounted_price').val(discountedPrice);
            }
        });
    }
</script>