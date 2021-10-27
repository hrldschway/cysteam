@extends('layouts.admin_noside')

@section('content')

<div class="row mt-30 m-auto container-1">

    <div>
        <h2 class="text-dark-200 font-weight-bolder  header__title">Cashier and Purchaser</h2>
        <p class="header__text">These are the features you can access according to your role</p>
    </div>

    <div class="feature">

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('bookings.index') }}">
            <i class="fas fa-desktop feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Bookings
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('inventories.index') }}">
            <i class="fas fa-list-ol feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Inventory
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('items.index') }}">
            <i class="fas fa-list-ol feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Items
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('purchaseRequests.index') }}">
            <i class="fas fa-shopping-cart feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Purchases
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('collections.index') }}">
            <i class="fas fa-hand-holding-usd feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Collections
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('deliveries.index') }}">
            <i class="fas fa-motorcycle feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Deliveries
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('receipts.index') }}">
            <i class="fas fa-receipt feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Receipts
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('customers.index') }}">
            <i class="fas fa-users feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Customers
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('suppliers.index') }}">
            <i class="fas fa-user-edit feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Suppliers
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('truckings.index') }}">
            <i class="fas fa-truck feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Truckings
            </span>
        </a>
        
    </div>

</div>

@endsection
