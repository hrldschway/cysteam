@extends('layouts.admin')

@section('title', 'Debts')

@section('content')

<div class="row">
    {{-- Total Balance --}}
    <div class="col-xl-6">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalDebts ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted font-size-sm">
                    Total Debts
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Total Balance --}}

    {{-- Customers --}}
    <div class="col-xl-6">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $customers->count() }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Customers
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Customers --}}
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Debts
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('debts.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>New Record
            </a>
            <!--end::Button-->
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">

                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Amount Due</th>
                                <th>Due Date</th>
                                <th>Remarks</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($debts as $debt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <a href="{{ route('customers.show', $debt->customer->id) }}">
                                            {{ $debt->customer->company }} ({{ $debt->customer->personnel_name }})
                                            </a>
                                            {{-- {{ dd($debt->customer->id) }} --}}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                @money($debt->amount_due ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ date('F j, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $debt->remarks }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex align-items-center d-inline">
                                        <div class="ml-3">
                                            {{-- <a href="{{ route('collections.create', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Collect
                                            </a>

                                            <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Transactions
                                            </a> --}}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>


                @if(method_exists($debts, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $debts->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
</div>

@endsection
