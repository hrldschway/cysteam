@extends('layouts.admin_noside')

@section('content')

<div class="row mt-30 m-auto container-1">

    <div>
        <h2 class="text-dark-200 font-weight-bolder  header__title">Admin and Cashier</h2>
        <p class="header__text">These are the features you can access according to your role</p>
    </div>

    <div class="feature feature__items-5">

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('pos.index') }}">
            <i class="fas fa-desktop feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Bookings
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('receipts.index') }}">
            <i class="fas fa-receipt feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Receipts
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('collections.index') }}">
            <i class="fas fa-hand-holding-usd feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Collection
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('customers.index') }}">
            <i class="fas fa-users feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Customer
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('items.index') }}">
            <i class="fas fa-list feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Items
            </span>
        </a>
        
    </div>

</div>

@endsection
