@extends('layouts.admin_noside')

@section('content')

<div class="row mt-30 m-auto container-1">

    <div>
        <h2 class="text-dark-200 font-weight-bolder  header__title">Purchaser</h2>
        <p class="header__text">These are the features you can access according to your role</p>
    </div>

    <div class="feature">

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('inventories.index') }}">
            <i class="fas fa-list-ol feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Inventory
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('suppliers.index') }}">
            <i class="fas fa-user-edit feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Supplier
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestStates['ALL']))) }}">
            <i class="fas fa-shopping-cart feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Purchases
            </span>
        </a>

    </div>

</div>

@endsection
