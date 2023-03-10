@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilterWithYear', true)

@section('content')
<div class="row"> 
    <div class="col-xl-4">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalExpenses ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Expenses
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-coins text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Expense Category</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <div>
                <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" id="list-4-tab" data-toggle="tab" href="#list-5" role="tab"
                            aria-controls="list-4" aria-selected="false">List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="chart-4-tab" data-toggle="tab" href="#chart-5" role="tab"
                            aria-controls="chart-4" aria-selected="true">Graph</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-5">
                    <div class="row px-10">
                        <div class="col-md-12 table-responsive">
                            @if($expenseDistributions->isNotEmpty())
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                    <thead>
                                        <tr class="d-flex border-bottom justify-content-between">
                                            <th class="border-0">Employee</th>
                                            <th class="border-0">Expenses</th> 
                                        </tr>
                                    </thead>
        
                                    <tbody>
                                        @foreach($expenseDistributions as $expenseDistribution)
                                        <tr class="d-flex align-items-center justify-content-between">
                                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                                @if ($expenseDistribution->accountTitle)
                                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                                    <div class="symbol-label">
                                                        {{ strToUpper(substr($expenseDistribution->accountTitle->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <span
                                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $expenseDistribution->accountTitle->name}}</span>
                                                </div>
                                                @endif
                                            </td>
                                            <td class="p-1 border-bottom-0">
                                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                                    @money($expenseDistribution->amount ?? 0, 'PHP')
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
        
                            @if(method_exists($expenseDistributions, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $expenseDistributions->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-5">
                    <div id="expenses_report_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Expense by Employee</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <div>
                <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" id="list-4-tab" data-toggle="tab" href="#list-4" role="tab"
                            aria-controls="list-4" aria-selected="false">List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="chart-4-tab" data-toggle="tab" href="#chart-4" role="tab"
                            aria-controls="chart-4" aria-selected="true">Graph</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-4">
                    <div class="row px-10">
                        <div class="col-md-12 table-responsive">
                            @if($expenses->isNotEmpty())
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                    <thead>
                                        <tr class="d-flex border-bottom justify-content-between">
                                            <th class="border-0">Employee</th>
                                            <th class="border-0">Expenses</th> 
                                        </tr>
                                    </thead>
        
                                    <tbody>
                                        @foreach($expenses as $expense)
                                        <tr class="d-flex align-items-center justify-content-between">
                                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                                    <div class="symbol-label">
                                                        {{ strToUpper(substr($expense->employee->fullname, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <span
                                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $expense->employee->full_name }}</span>
                                                </div>
                                            </td>
                                            <td class="p-1 border-bottom-0">
                                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                                    @money($expense->amount ?? 0, 'PHP')
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
        
                            @if(method_exists($expenses, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $expenses->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-4">
                    <div id="employee_expense_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#expenses_report_chart',
            url: "@chart('expenses_report_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE', '#FFC8A2', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9',
            '#FCB9AA', '#FFDBCC', '#ECEAE4', '#A2E1DB', '#55CBCD'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });

        const chart2 = new Chartisan({
            el: '#employee_expense_chart',
            url: "@chart('employee_expense_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#55CBCD', '#A2E1DB', '#ECEAE4', '#FFDBCC', '#FCB9AA', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9', '#FFC8A2', '#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });
    </script>
@endpush