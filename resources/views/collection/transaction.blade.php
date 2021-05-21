@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transactions</a>
    </li>
@endsection

@section('content')
<h1>Statement of Account</h1>
<div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end">
    <a href="{{ route('medias.show', ['customers', $customer->id]) }}" class="btn btn-white font-weight-bolder no-printme m-1">
        View Documents
    </a>
</div>

<div class="card card-custom mb-10">
    
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer</span>
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $customer->id) }}">
                                        @if (!$customer->company)
                                            {{ $customer->personnel_name }}
                                        @else
                                            {{ $customer->company }}
                                        @endif
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Outstanding Balance</span>
                                </td>
                                <td>
                                    @if ($customer->outstanding_balance <= 0)
                                        Paid
                                    @else
                                        @money($customer->outstanding_balance, 'PHP')
                                    @endif
                                </td>
                            </tr>
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title d-flex justify-content-between">
            <h3 class="card-label">
                Transactions
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('debts.create', ['from' => url()->current(), 'customerId' => $customer->id]) }}" class="btn btn-sm btn-primary mr-3">
                <i class="icon-xl la la-plus"></i>Create Debt
            </a>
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
                                <th>Date</th>
                                <th>Debt</th>
                                <th>Payment</th>
                                <th>Due Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($customer->collections->sortByDesc('id') as $collection)
                                <tr>
                                    <td>
                                        {{ $collection->created_at }}
                                    </td>
                                    <td>
                                        @switch($collection->collect_type)
                                            @case("App\Models\Cart")
                                                <span>@money($collection->collect->total_sales, 'PHP') (Cart)</span>
                                                @if ($collection->collect->si_number)
                                                    SI No.:
                                                    <span class="text-danger">
                                                        {{ $collection->collect->si_number }}
                                                    </span>
                                                @elseif ($collection->collect->dr_number)
                                                    DR No.:
                                                    <span class="text-danger">
                                                        {{ $collection->collect->dr_number }}
                                                    </span>
                                                @else
                                                    Ref No.:
                                                    <span class="text-danger">
                                                        {{ $collection->collect->reference_number }}
                                                    </span>
                                                @endif
                                                @break
                                            @case("App\Models\Debt")
                                                <span>@money($collection->collect->amount_due, 'PHP') (Debt)</span>
                                                @break
                                            @default
                                        @endswitch
                                    </td>

                                    <td>
                                        @php
                                            if ($collection->collect_type === "App\Models\Payment") {
                                                echo money($collection->collect->amount, 'PHP');
                                            }
                                        @endphp
                                    </td>
                                    <td>
                                        @if ($collection->collect_type != 'App\Models\Payment')
                                            @if (!is_null($collection->collect->due_date_at))
                                                {{ date('F j, Y', strtotime($collection->collect->due_date_at)) }}
                                            @else
                                                Set Due Date
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if ($collection->collect_type != 'App\Models\Payment' && $collection->is_paid == 0 && !is_null($collection->collect->due_date_at))
                                            <a href="{{ route('payments.create', $collection->id) }}"> 
                                                <button class="btn btn-success font-weight-bolder text-nowrap">Collect Payment</button>
                                            </a>
                                        @endif

                                        @if ($collection->collect_type == 'App\Models\Cart')
                                            @if (is_null($collection->collect->due_date_at))
                                                <a href="{{ route('cart.setDueDate', $collection->collect_id) }}" class="btn btn-sm btn-primary">
                                                    Set Due Date
                                                </a>  
                                            @endif
                                            <a href="{{ route('reports.receiptDetail', $collection->collect_id) }}" class="btn btn-sm btn-clean btn-icon" title="View details">
                                                <i class="la la-eye"></i>
                                            </a>
                                        @endif
                                        @if ($collection->collect_type == 'App\Models\Payment')
                                            <a href="{{ route('payments.receipt', [$collection->id, $collection->collect_id]) }}"  class="btn btn-sm btn-clean btn-icon" title="View payment receipt">
                                                <i class="la la-eye"></i>
                                            </a> 
                                        @endif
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

@endsection
