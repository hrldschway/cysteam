@extends('layouts.admin')

@section('title', 'Collection')

@section('content')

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
                                    <a href="">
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
            <a href="{{ route('debts.create', ['from' => url()->current(), 'customerId' => $customer->id]) }}" class="btn btn-sm btn-warning mr-3">
                Create Debt
            </a>
            {{-- <a href="{{ route('payments.create', $customer->id) }}" class="btn btn-sm btn-primary">
                Payment
            </a> --}}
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
                                <th>Date</th>
                                <th>Debt</th>
                                <th>Payment</th>
                                <th>Due Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($customer->collections->sortByDesc('id') as $collection)
                                @if (!$collection->collect)
                                    <tr>
                                        <td>
                                            {{ $collection->id }} {{ $collection->created_at }}
                                        </td>
                                        <td>
                                            @php
                                                switch($collection->collect_type)
                                                {
                                                    case "App\Models\Cart":
                                                        echo " (Cart)";
                                                        break;
                                                    case "App\Models\Debt":
                                                        echo "(Debt)";
                                                        break;
                                                }
                                            @endphp
                                        </td>
                                        <td colspan="3">
                                            This collection is deleted
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>
                                            {{ $collection->id }} {{ $collection->created_at }}
                                        </td>
                                        <td>
                                            @php
                                                switch($collection->collect_type)
                                                {
                                                    case "App\Models\Cart":
                                                        echo money(object_get($collection->collect, 'total_sales', 0), 'PHP') . " (Cart)";
                                                        break;
                                                    case "App\Models\Debt":
                                                        echo money(object_get($collection->collect, 'amount_due', 0), 'PHP') . " (Debt)";
                                                        break;
                                                }
                                            @endphp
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
                                                @if (!is_null($collection->due_date_at))
                                                    {{ date('F j, Y', strtotime($collection->due_date_at)) }}
                                                @else
                                                    Set Due Date
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if ($collection->collect_type != 'App\Models\Payment' && $collection->is_paid == 0 && !is_null($collection->due_date_at))
                                                <a href="{{ route('collections.payments', $collection->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                    <i class="fas fa-cash-register"></i>
                                                </a>
                                            @endif

                                            @if ($collection->collect_type == 'App\Models\Cart')
                                                @if (is_null($collection->due_date_at))
                                                    <a href="{{ route('cart.setDueDate', $collection->collect_id) }}" class="btn btn-sm btn-primary">
                                                        Set Due Date
                                                    </a>  
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
