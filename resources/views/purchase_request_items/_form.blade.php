{{-- Item --}}
<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6">
        <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" id="item">
            @foreach ($items as $item)
                <option value="{{ $item->id }}" 
                    {{ isset($purchaseRequestItem) && $purchaseRequestItem->item_id == $item->id ? 'selected' : null }}
                >
                    {{ ucwords($item->name) }}
                </option>
            @endforeach
        </select>

        @error('item_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Item --}}

@include('purchase_request_items._suppliers')

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $purchaseRequestItem->quantity ?? null) }}" placeholder="Enter the quantity." required>

        @error('quantity')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Quantity --}}

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#item').on("select2:select", function (e) {
            let item = $('#item').select2().val();
            fetch_data(item);
        });

        $("#item").change(function() {
            let item = $("#item").val();
            fetch_data(item);
        })

        fetch_data();

        $(document).on('change', '#supplier', function() {
            setTimeout(function() {
                $('#price').val($('#supplier option:selected').text().trim().split(" ").pop().replace(',', ''));
            }, 100);
        });

        function fetch_data(item = null) {
            $.ajax({
                url:"{{ route('supplierItems.filterSuppliers') }}",
                method:"GET",
                data:{
                    item, item
                },
                success:function(data) {
                    $('#suppliers').html(data);

                    setTimeout(function() {
                        $('#price').val($('#supplier option:selected').text().trim().split(" ").pop().replace(',', ''));
                    }, 100);
                }
            })
        }
    </script>
@endpush