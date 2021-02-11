@extends('layouts.admin')

@section('title', 'Collection')

@section('content')

<div class="row">
    {{-- Total Outstanding Balance --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    @money($customers->sum('outstanding_balance') ?? 0, 'PHP')
                </span>
                <span class="font-weight-bold text-muted font-size-sm">
                    Total Outstanding Balance
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Total Outstanding Balance --}}

    {{-- Total Collection --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    @money($customers->sum('total_collection') ?? 0, 'PHP')
                </span>
                <span class="font-weight-bold text-muted font-size-sm">
                    Total Collection
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Total Collection --}}

    {{-- Customers --}}
    <div class="col-xl-3">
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

    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                    {{ $dueCount }}
                </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <a href="{{ route('collections.dues') }}">
                        Collection Due
                    </a>
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collections
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($customers->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Outstanding Balance</th>
                                        <th>Last Payment</th>
                                        <th>Last Payment At</th>
                                        <th>Credit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <a href="{{ route('customers.show', $customer->id) }}">
                                                @if (!$customer->company)
                                                    {{ $customer->personnel_name }}
                                                @else
                                                    {{ $customer->company }}
                                                @endif
                                            </a>
                                        </td>
                                        <td>
                                            @if ($customer->outstanding_balance > 0)
                                                @money($customer->outstanding_balance, 'PHP')
                                            @else
                                                Paid
                                            @endif
                                        </td>

                                        <td>
                                            @money($customer->last_payment_transaction['amount'] ?? 0, 'PHP')
                                        </td>

                                        <td>
                                            {{ $customer->last_payment_transaction['created_at'] ?? "" }}
                                        </td>

                                        <td>
                                            @money($customer->credit_limit ?? 0, 'PHP')
                                        </td>

                                        <td class="text-right">
                                            <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif


                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $customers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
