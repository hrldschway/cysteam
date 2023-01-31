@extends('layouts.admin')

@section('title', 'Show Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Salesperson Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Salesperson Details
            </h3>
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
                                    <span class="text-muted">User</span>
                                </td>
                                <td>
                                    {{ $salesperson->user->name }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description</span>
                                </td>
                                <td>
                                    {{ $salesperson->description }}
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

@livewire('salespersons.customers.index', ['salespersonId' => $salesperson->id])
@endsection
