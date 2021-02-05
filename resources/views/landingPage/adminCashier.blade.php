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
        
    </div>

</div>

@endsection
