@extends('layouts.admin')

@section('title', 'Collection Dues')

@section('content')

<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    {{ $dueCount }}
                </span>
                <span class="font-weight-bold text-muted font-size-sm">
                    Due
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    {{ $dueTodayCount }}
                </span>
                <span class="font-weight-bold text-warning font-size-sm">
                    Dues Today
                </span>
            </div>
        </div>
    </div>
    

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    {{ $overdueCount }}
                </span>
                <span class="font-weight-bold text-muted font-size-sm">
                    <a href="{{ route('collections.overdue') }}">
                        Overdue
                    </a>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collection Dues
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($collections->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Due in</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($collections as $collection)
                                        @if ($collection->due_date_at >= Carbon\Carbon::today()->toDateString())
                                            <tr>
                                                <td>
                                                    <a href="{{ route('customers.show', $collection->customer->id) }}">
                                                        @if (!$collection->customer->company)
                                                            {{ $collection->customer->personnel_name }}
                                                        @else
                                                            {{ $collection->customer->company }}
                                                        @endif
                                                    </a>
                                                </td>

                                                <td>
                                                    @if ($collection->collect_type == 'App\Models\Cart')
                                                        @money($collection->collect->total_sales ?? 0, 'PHP')
                                                    @elseif ($collection->collect_type == 'App\Models\Debt')
                                                        @money($collection->collect->amount_due ?? 0, 'PHP')
                                                    @endif
                                                </td>

                                                <td>
                                                        {{ $collection->due_date_at->diffForHumans()  }}
                                                </td>

                                                <td>
                                                    @if ($collection->due_date_at) 
                                                        {{ date('F j, Y', strtotime($collection->due_date_at)) }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        @if(method_exists($collections, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $collections->links() }}
                            </div> 
                        @endif 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
