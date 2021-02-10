@extends('layouts.admin')

@section('title', 'Pending Purchase Orders')

@section('content')
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Pending Purchase Order
                </h3>
            </div>
        </div>

        @include('purchase_orders._list')
    </div>
@endsection