{{-- Transaction Number --}}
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
{{-- Transaction Number --}}

{{-- Voyage Number --}}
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
{{-- Voyage Number --}}

{{-- Carrier --}}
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
{{-- Carrier --}}

{{-- Shipper --}}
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
{{-- Shipper --}}

{{-- Consignee --}}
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
{{-- Consignee --}}

{{-- Origin --}}
<div class="form-group row">
    <label for="origin" class="col-md-4 col-form-label text-md-right">Origin:</label>

    <div class="col-md-6">
        <select name="origin" class="form-control searchable-select @error('origin') is-invalid @enderror" id="origin">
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
{{-- Origin --}}

{{-- Destination --}}
<div class="form-group row">
    <label for="destination" class="col-md-4 col-form-label text-md-right">Destination:</label>

    <div class="col-md-6">
        <select name="destination" class="form-control searchable-select @error('destination') is-invalid @enderror" id="destination">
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
{{-- Destination --}}

{{-- Mode of Payment --}}
<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" class="form-control searchable-select @error('mode_of_payment') is-invalid @enderror" id="mode_of_payment">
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
{{-- Mode of Payment --}}

{{-- Shipped Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Shipped Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="shipped_date" value="{{ old('shipped_date', isset($waybill) ? date('m/d/Y', strtotime($waybill->shipped_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('shipped_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Shipped Date --}}

{{-- Received Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Received Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="received_date" value="{{ old('received_date', isset($waybill) ? date('m/d/Y', strtotime($waybill->received_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('received_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Received Date --}}

{{-- Image Input Field --}}
<div class="form-group row">
    <label for="image" class="col-md-4 col-form-label text-md-right">Image:</label>

    <div class="col-md-6">
        @error('image')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <input class="form-control-file" type="file" name="image" accept="image/*">
    </div>
</div>
{{-- Image Input Field --}}

