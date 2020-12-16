@extends('layouts.admin')

@section('title', 'Expenses')

@section('content')

<div class="row">
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="fas fa-users icon-xl text-warning"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $expenses->unique('user_id')->count() }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Employees</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="fas fa-university icon-xl text-warning"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalExpenses ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Expenses</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
</div>

{{-- Items Table --}}
<x-items-table 
    :items="$expenses"
    :modelName="'Expense'" 
    :columns="['user:name', 'expense_category', 'particulars', 'reference', 'payee', 'amount', 'date_expense']"/>
{{-- Items Table --}}

@endsection