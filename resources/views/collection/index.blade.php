@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Collections</a>
    </li>
@endsection

@section('content')

<div class="row">
    {{-- Total Outstanding Balance --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalReceivables->sum('outstanding_balance') ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Receivables
                </span>
            </div>
        </div>
    </div>
    {{-- Total Outstanding Balance --}}

    {{-- Customers --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomers }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                </span>
            </div>
        </div>
    </div>
    {{-- Customers --}}
    {{-- Collection Due --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $dueCount }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <a href="{{ route('collections.dues') }}">
                        Collection Due
                    </a>
                </span>
            </div>
        </div>
    </div>
    {{-- Collection Due --}}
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
                                        <th>Credit Limit</th>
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

                                        <td title="{{ $customer->last_payment_transaction['created_at'] ?? "" }}">
                                            {{ isset($customer->last_payment_transaction['created_at']) ? Carbon\Carbon::parse($customer->last_payment_transaction['created_at'])->diffForHumans() : "" }}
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
