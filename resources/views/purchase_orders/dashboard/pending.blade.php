@extends('layouts.admin')

@section('title', 'Pending Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.index') }}" class="text-primary">Purchase Orders</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Pending Purchase Orders</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Pending Purchase Orders
                </h3>
            </div>
        </div>

        @include('purchase_orders._list')
    </div>
@endsection