@extends('layouts.admin')

@section('title', 'Set Expiration')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receipts.index') }}" class="text-primary">Overview</a>
    </li>
    
    <li class="breadcrumb-item">
        <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="text-primary">Receipt Details</a>
    </li>
    
    <li class="breadcrumb-item">
        <a class="text-muted">Set Expiration</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Set Expiration</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('cart.setExpirationStore', $cart->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="receipt_item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                        
                            <div class="col-md-6">
                                <select name="receipt_item_id" class="form-control searchable-select @error('receipt_item_id') is-invalid @enderror" data-placeholder="Select Item" required>
                                        <option value=""></option>
                                    @foreach($receipt->receiptItems as $receiptItem)
                                        <option value="{{ $receiptItem->id }}">
                                            {{ $receiptItem->item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            
                                @error('receipt_item_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="lot_number" class="col-md-4 col-form-label text-md-right">Lot Number:</label>
                        
                            <div class="col-md-6">
                                <input id="lot_number" type="text" class="form-control @error('lot_number') is-invalid @enderror"
                                    name="lot_number" placeholder="Lot Number">
                        
                                @error('lot_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Expiration Date:</label>
                            <div class="col-md-6">
                                <div class="input-group date">
                                    <input type="text" class="form-control datepicker @error('expiration_date') is-invalid @enderror"
                                        name="expiration_date" readonly placeholder="Select Date" required/>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                    
                                    @error('expiration_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-app-create">
                                    Create
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
