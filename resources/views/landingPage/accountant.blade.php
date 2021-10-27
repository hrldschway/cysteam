@extends('layouts.admin_noside')

@section('content')

<div class="row mt-30 m-auto container-1">

    <div>
        <h2 class="text-dark-200 font-weight-bolder  header__title">Accountant</h2>
        <p class="header__text">These are the features you can access according to your role</p>
    </div>

    <div class="feature">
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('inventories.valuation') }}">
            <i class="fas fa-chart-line feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Valuation
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('endingInventories.index') }}">
            <i class="fas fa-list feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Ending Inventory
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('expenses.index') }}">
            <i class="fas fa-money-bill feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Expenses
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('receipts.index') }}">
            <i class="fas fa-receipt feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Receipt Reports
            </span>
        </a>
    
        <a class="nav-link py-10 rounded  feature-card" href="{{ route('reports.expenses') }}">
            <i class="fas fa-chart-bar feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Expense Reports
            </span>
        </a>

        <a class="nav-link py-10 rounded  feature-card" href="{{ route('accountTitles.index') }}">
            <i class="fas fa-calculator feature-card__icon"></i>
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center feature-card__text">
                Accounting
            </span>
        </a>
        
    </div>

</div>

@endsection