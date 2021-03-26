@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payments</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    @php
                        switch($collection->collect_type)
                        {
                            case "App\Models\Cart":
                                echo "Cart Collection";
                                break;
                            case "App\Models\Debt":
                                echo "Debt Collection";
                                break;
                        }
                    @endphp
                </h3>
            </div>
            
            <div class="card-toolbar">
                <a href="{{ route('payments.create', $collection->id) }}" class="btn btn-sm btn-primary">
                    Payment
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Customer</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('customers.show', $collection->customer->id) }}">
                                            @if (!$collection->customer->company)
                                                {{ $collection->customer->personnel_name }}
                                            @else
                                                {{ $collection->customer->personnel_name }} ({{ $collection->customer->company }})
                                            @endif
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Due Date</span>
                                    </td>
                                    <td>
                                        {{ $collection->due_date_at->format('F j, Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Debt</span>
                                    </td>
                                    <td>
                                        @php
                                            switch($collection->collect_type)
                                            {
                                                case "App\Models\Cart":
                                                    $debt = $collection->collect->total_sales - $collection->payments->sum('amount');
                                                    echo money($debt, 'PHP');
                                                    break;
                                                case "App\Models\Debt":
                                                    $debt = $collection->collect->amount_due - $collection->payments->sum('amount');
                                                    echo money($debt, 'PHP');
                                                    break;
                                            }
                                        @endphp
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
@endsection
