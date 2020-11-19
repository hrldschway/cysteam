@extends('layouts.admin')

@section('title', 'Employee Sales')

@section('content')
    
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Employee Sales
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
                                <th>Employee Name</th>
                                <th>Gross Sales</th>
                                <th>Vatable Sales</th>
                                <th>VAT Amount</th>
                                <th>Gross Profit</th>
                                <th>Cost of Sales</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ number_format($user->carts->sum('gross_sales'), 2) }}</td>
                                <td>{{ number_format($user->carts->sum('vatable_sales'), 2) }}</td>
                                <td>{{ number_format($user->carts->sum('vat_amount'), 2) }}</td>
                                <td>{{ number_format($user->carts->sum('gross_profit'), 2) }}</td>
                                <td>{{ number_format($user->carts->sum('cost_of_sales'), 2) }}</td>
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