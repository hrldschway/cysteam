@extends('layouts.admin')

@section('title', 'Receipts')

@section('content')

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Receipts
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="button">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Receipt no.</th>
                                <th>Date</th>
                                <th>Employee</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Payment Type</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($carts as $cart)
                            <tr>
                                <td>{{ $cart->reference_number }}</td>
                                <td>{{ $cart->created_at }}</td>
                                <td>{{ $cart->user->name }}</td>
                                <td>{{ $cart->customer ? $cart->customer->company : "" }}</td>
                                <td>{{ $cart->gross_sales }}</td>
                                <td>{{ $cart->payment_type }}</td>
                                <td nowrap="">
                                    <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
