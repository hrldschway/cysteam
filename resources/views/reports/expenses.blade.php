@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Expenses</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
<div class="row">
        <div class="col-xl-6">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Expense Type</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <div class="card-body pt-2">
                    <div id="expenses_report_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalExpenses ?? 0, 'PHP')
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Expenses
                    </span>
                </div>
            </div>
        </div>
</div>
<div class="d-flex justify-content-end">
    <a class="btn btn-primary font-weight-bolder m-2 float-right" href="
    {{ route('reports.exportExpenses', 
        ['filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expenses By Category
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchQuery" value="{{ request()->searchQuery }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="start" value="{{ request()->start }}">
                            <input type="hidden" name="end" value="{{ request()->end }}">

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
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Expense Category</th>
                                <th>Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @foreach ($expenses as $expense)
                                <tr>
                                    <td>{{ $expense->expense_category }}</td>
                                    <td>@money($expense->amount ?? 0, 'PHP')</td>
                                    
                                    <td nowrap="">
                                        <a href="{{ route('expenses.details', ['expenseCategory' => $expense->expense_category, 'date' => $filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#expenses_report_chart',
            url: "@chart('expenses_report_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });
    </script>
@endpush