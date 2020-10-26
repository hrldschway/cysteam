{{-- Medicine --}}
<div class="form-group row">
    <label for="medicine_id" class="col-md-4 col-form-label text-md-right">Medicine:</label>

    <div class="col-md-6">
        <select name="medicine_id" class="form-control @error('medicine_id') is-invalid @enderror" id="medicine">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" 
                    {{ isset($purchaseRequestItem) && $purchaseRequestItem->medicine_id == $medicine->id ? 'selected' : null }}
                >
                    {{ ucwords($medicine->name) }}
                </option>
            @endforeach
        </select>

        @error('medicine_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Medicine --}}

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

{{-- Price --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $purchaseRequestItem->price ?? null) }}" placeholder="Enter the price." required>

        @error('price')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Price --}}

{{-- State --}}
<div class="form-group row">
    <label for="state" class="col-md-4 col-form-label text-md-right">State:</label>

    <div class="col-md-6">
        <select name="state" class="form-control" id="state">
            @foreach ($purchaseRequestItemStates as $purchaseRequestItemState)

                @if($purchaseRequestItemState == 'Accepted')
                    <option value="{{ $purchaseRequestItemState }}" selected="selected">{{ ucwords($purchaseRequestItemState) }}</option>
                    @continue
                @endif

                <option value="{{ $purchaseRequestItemState }}" {{ isset($purchaseRequestItem) && $purchaseRequestItem->state == $purchaseRequestItemState ? 'selected' : null }}>{{ ucwords($purchaseRequestItemState) }}</option>
            @endforeach
        </select>

        @error('state')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- State --}}

{{-- Todo: Move to js file next week. --}}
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
                $('#suppliers').html(data);

                setTimeout(function() {
                    $('#price').val(parseFloat($('#supplier option:selected').text().match(/[\d\.]+/)));
                }, 250);
            }
        })
    }
</script>
