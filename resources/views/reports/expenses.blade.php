@extends('layouts.admin')

@section('title', 'Expenses')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filter</h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>

    </div>
</div>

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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($expenses->sum('amount') ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Expenses</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
</div>

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expenses
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchUser" value="{{ request()->searchUser }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    @if ($expenses->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Date Expense</th>
                                    <th>Expenses</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($expenses as $expense)
                                <tr>
                                    <td><a href="{{ route('users.show', $expense->user->id) }}">{{ $expense->user->name }}</a></td>
                                    <td>{{ $expense->date_expense }}</td>
                                    <td>@money($expense->amount ?? 0, 'PHP')</td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <!--end: Datatable-->
                    @endif

                    @if(method_exists($expenses, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $expenses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
