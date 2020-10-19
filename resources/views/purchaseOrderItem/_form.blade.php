
<div class="card-body">
    <div class="form-group">
        <label>Medicine <span class="text-danger">*</span></label>

        <select name="medicine_id" class="form-control  @error('medicine_id') is-invalid @enderror" id="medicine">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->medicine_id == $medicine->id ? 'selected' : null) }}>{{ ucwords($medicine->name) }}</option>
            @endforeach
        </select>

        @error('medicine_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    @include('purchaseOrderItem._suppliers')

    <div class="form-group">
        <label>Quantity <span class="text-danger">*</span></label>
        <input type="text" placeholder="Enter purchase order item quantity." class="form-control @error('quantity') is-invalid @enderror" name="quantity" id="quantity" value="{{ old('quantity', $purchaseOrderItem->quantity ?? null) }}" required/>
        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="form-group">
        <label>Price <span class="text-danger">*</span></label>
        <input type="text" placeholder="Enter purchase order item price." class="form-control @error('price') is-invalid @enderror" name="price" id="price" value="{{ old('price', $purchaseOrderItem->price ?? null) }}" required/>
        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    {{-- Purchase Order Item State --}}
    <div class="form-group">
        <label for="state">Purchase Order Item State:</label>

        <select name="state" class="form-control" id="state">
                @foreach ($purchaseOrderItemStates as $purchaseOrderItemState)

                    @if($purchaseOrderItemState == 'Accepted')
                        <option value="{{ $purchaseOrderItemState }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->state == $purchaseOrderItemState) || request()->is('*/create') ? 'selected' : null }}>{{ ucwords($purchaseOrderItemState) }}</option>
                        @continue
                    @endif

                    <option value="{{ $purchaseOrderItemState }}" {{ isset($purchaseOrderItem) && $purchaseOrderItem->state == $purchaseOrderItemState ? 'selected' : null }}>{{ ucwords($purchaseOrderItemState) }}</option>
                @endforeach
        </select>

        @error('state')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    {{-- Purchase Order Item State --}}

</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

<script>

    $("#medicine").change(function() {
        let medicine = $("#medicine option:selected").val();

        fetch_data(medicine);
    })

    fetch_data();

    $('#supplier').change(function() {
        setTimeout(function() {
            $('#price').val(parseFloat($('#supplier option:selected').text().match(/[\d\.]+/)));
        }, 250);
    })

    function fetch_data(medicine = 1) {

        $.ajax({
            url:"{{ route('supplierItems.filterSuppliers') }}",
            method:"GET",
            data:{
                medicine, medicine
            },
            success:function(data) {
                console.log(data)
                $('#suppliers').html(data);

                setTimeout(function() {
                    $('#price').val(parseFloat($('#supplier option:selected').text().match(/[\d\.]+/)));
                }, 250);
            }
        })
    }
</script>
