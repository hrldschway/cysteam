@extends('layouts.admin_noside')

@section('content')

<div class="row mt-30 m-auto container-1">

    <div>
        <h2 class="text-dark-200 font-weight-bolder  header__title">Admin and Purchaser</h2>
        <p class="header__text">These are the features you can access according to your role</p>
    </div>

    <div class="feature">

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('pos.index') }}">
            <i class="fas fa-desktop feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                POS
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('reports.receipts') }}">
            <i class="fas fa-receipt feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Receipts
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('collections.index') }}">
            <i class="fas fa-hand-holding-usd feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Collection
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('customers.index') }}">
            <i class="fas fa-users feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Customer
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('items.index') }}">
            <i class="fas fa-list feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Items
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('inventories.index') }}">
            <i class="fas fa-list-ol feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Inventory
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('suppliers.index') }}">
            <i class="fas fa-user-edit feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Supplier
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestStates['ALL']))) }}">
            <i class="fas fa-shopping-cart feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
                Purchases
            </span>
        </a>
        
    </div>

</div>

@endsection
