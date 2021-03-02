@extends('layouts.admin')

@section('title', 'Dues Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.index') }}" class="text-muted">Purchase Orders</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Dues Purchase Orders</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Dues Purchase Orders
                </h3>
            </div>
        </div>

        @include('purchase_orders._list')
    </div>
@endsection