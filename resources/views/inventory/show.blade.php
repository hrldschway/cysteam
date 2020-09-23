@extends('layouts.admin')

@section('title', 'Show Inventory')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Inventory Info</div>

                <div class="card-body">
                    {{-- Medicine --}}
                    <div class="form-group row">
                        <label for="medicine_id" class="col-md-3 col-form-label text-md-right">Medicine:</label>

                        <div class="col-md-6">
                            <label for="medicine_id" class="col-md-9 col-form-label text-md-left">{{ $inventory->medicine->name }}</label>
                        </div>
                    </div>
                    {{-- Medicine --}}

                    {{-- User --}}
                    <div class="form-group row">
                        <label for="user_id" class="col-md-3 col-form-label text-md-right">User:</label>

                        <div class="col-md-6">
                            <label for="user_id" class="col-md-9 col-form-label text-md-left">{{ $inventory->user->name }}</label>
                        </div>
                    </div>
                    {{-- User--}}

                    {{-- Purchase Price --}}
                    <div class="form-group row">
                        <label for="purchase_price" class="col-md-3 col-form-label text-md-right">Purchase Price:</label>

                        <div class="col-md-6">
                            <label for="purchase_price" class="col-md-9 col-form-label text-md-left">{{ $inventory->purchase_price }}</label>
                        </div>
                    </div>
                    {{-- Purchase Price --}}

                    {{-- Cost Price --}}
                    <div class="form-group row">
                        <label for="cost_price" class="col-md-3 col-form-label text-md-right">Cost Price:</label>

                        <div class="col-md-6">
                            <label for="cost_price" class="col-md-9 col-form-label text-md-left">{{ $inventory->cost_price }}</label>
                        </div>
                    </div>
                    {{-- Cost Price --}}

                    {{-- Item Price --}}
                    <div class="form-group row">
                        <label for="item_price" class="col-md-3 col-form-label text-md-right">Item Price:</label>

                        <div class="col-md-6">
                            <label for="item_price" class="col-md-9 col-form-label text-md-left">{{ $inventory->item_price }}</label>
                        </div>
                    </div>
                    {{-- Item Price --}}

                    {{-- Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-3 col-form-label text-md-right">Quantity:</label>

                        <div class="col-md-6">
                            <label for="quantity" class="col-md-9 col-form-label text-md-left">{{ $inventory->quantity }}</label>
                        </div>
                    </div>
                    {{-- Quantity --}}
                    
                    {{-- Trade Type --}}
                    <div class="form-group row">
                        <label for="trade_type" class="col-md-3 col-form-label text-md-right">Trade Type:</label>

                        <div class="col-md-6">
                            <label for="trade_type" class="col-md-9 col-form-label text-md-left">{{ $inventory->trade_type }}</label>
                        </div>
                    </div>
                    {{-- Trade Type --}}

                    {{-- Trade Type --}}
                    <div class="form-group row">
                        <label for="warehouse" class="col-md-3 col-form-label text-md-right">Warehouse:</label>

                        <div class="col-md-6">
                            <label for="warehouse" class="col-md-9 col-form-label text-md-left">{{ $inventory->warehouse }}</label>
                        </div>
                    </div>
                    {{-- Trade Type --}}

                    {{-- Purchase Date --}}
                    <div class="form-group row">
                        <label for="purchase_date" class="col-md-3 col-form-label text-md-right">Purchase Date:</label>

                        <div class="col-md-6">
                            <label for="purchase_date" class="col-md-9 col-form-label text-md-left">{{ $inventory->purchase_date }}</label>
                        </div>
                    </div>
                    {{-- Purchase Date --}}

                    {{-- Inventory State --}}
                    <div class="form-group row">
                        <label for="state" class="col-md-3 col-form-label text-md-right">Inventory State:</label>

                        <div class="col-md-6">
                            <label for="state" class="col-md-9 col-form-label text-md-left">{{ $inventory->state }}</label>
                        </div>
                    </div>
                    {{-- Inventory State --}}
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
