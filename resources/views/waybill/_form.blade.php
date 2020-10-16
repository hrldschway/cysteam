{{-- Image Input Field --}}
<div class="form-group row">
    <label for="image" class="col-md-4 col-form-label text-md-right">Image:</label>

    <div class="col-md-6">
        <input class="form-control-file" type="file" name="image" accept="image/*">

        @error('image')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Image Input Field --}}

<div class="form-group row">
    <label for="transaction_number" class="col-md-4 col-form-label text-md-right">Transaction Number:</label>

    <div class="col-md-6">
        <input id="transaction_number" type="text" class="form-control @error('name') is-invalid @enderror" name="transaction_number" value="{{ old('transaction_number', $waybill->transaction_number ?? null) }}" placeholder="Waybill" required autofocus>

        @error('transaction_number')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="voy_no" class="col-md-4 col-form-label text-md-right">Voyage Number:</label>

    <div class="col-md-6">
        <input id="voy_no" type="text" class="form-control @error('name') is-invalid @enderror" name="voy_no" value="{{ old('voy_no', $waybill->voy_no ?? null) }}" placeholder="Voyage Number" required autofocus>

        @error('voy_no')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="carrier" class="col-md-4 col-form-label text-md-right">Carrier:</label>

    <div class="col-md-6">
        <input id="carrier" type="text" class="form-control @error('name') is-invalid @enderror" name="carrier" value="{{ old('carrier', $waybill->carrier ?? null) }}" placeholder="Carrier" required autofocus>

        @error('carrier')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="shipper" class="col-md-4 col-form-label text-md-right">Shipper:</label>

    <div class="col-md-6">
        <input id="shipper" type="text" class="form-control @error('name') is-invalid @enderror" name="shipper" value="{{ old('shipper', $waybill->shipper ?? null) }}" placeholder="Shipper" required autofocus>
        
        @error('shipper')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>  

<div class="form-group row">
    <label for="consignee" class="col-md-4 col-form-label text-md-right">Consignee:</label>

    <div class="col-md-6">
        <input id="consignee" type="text" class="form-control @error('name') is-invalid @enderror" name="consignee" value="{{ old('consignee', $waybill->consignee ?? null) }}" placeholder="Consignee" required autofocus>

        @error('consignee')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="origin" class="col-md-4 col-form-label text-md-right">Origin:</label>

    <div class="col-md-6">
        <select name="origin" class="form-control" id="origin">
            @foreach ($locations as $location)
                <option value="{{ $location }}" {{ (isset($waybill) && $waybill->origin == $location ? 'selected' : null) }}>{{ ucwords($location) }}</option>
            @endforeach
        </select>

        @error('origin')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="destination" class="col-md-4 col-form-label text-md-right">Destination:</label>

    <div class="col-md-6">
        <select name="destination" class="form-control" id="destination">
            @foreach (array_reverse($locations) as $location)
                <option value="{{ $location }}" {{ (isset($waybill) && $waybill->destination == $location ? 'selected' : null) }}>{{ ucwords($location) }}</option>
            @endforeach
        </select>

        @error('destination')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" class="form-control" id="mode_of_payment">
            @foreach ($modeOfPayments as $mode)
                <option value="{{ $mode }}" {{ (isset($waybill) && $waybill->mode_of_payment == $mode ? 'selected' : null) }}>{{ ucwords($mode) }}</option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="shipped_date" class="col-md-4 col-form-label text-md-right">Shipped Date:</label>

    <div class="col-md-6">
        <input id="shipped_date" type="date" class="form-control @error('shipped_date') is-invalid @enderror" name="shipped_date" value="{{ old('shipped_date', $waybill->shipped_date ?? date('Y-m-d')) }}" placeholder="Shipped Date" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="received_date" class="col-md-4 col-form-label text-md-right">Received Date:</label>

    <div class="col-md-6">
        <input id="received_date" type="date" class="form-control @error('received_date') is-invalid @enderror" name="received_date" value="{{ old('received_date', $waybill->received_date ?? date('Y-m-d')) }}" placeholder="Received Date" required autofocus>

        @error('received_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

