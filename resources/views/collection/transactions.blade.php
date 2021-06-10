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
    {{-- <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('collections.export', $collection->customer->id) }}">
        <i class="icon-xl la la-download"></i> Export
    </a>
    <a href="{{ route('medias.show', ['customers', $collection->customer->id]) }}" class="btn btn-white font-weight-bolder no-printme m-1">
        View Documents
    </a> --}}
    <div class="card-toolbar">
        <div class="dropdown dropdown-inline">
            <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Quick Actions</a>
            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                <!--begin::Navigation-->
                <ul class="navi navi-hover">
                    <li class="navi-header pb-1">
                        <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select Action:</span>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('collections.export', $collection->customer->id) }}" class="navi-link">
                            <span class="navi-icon">
                                <i class="la la-download"></i>
                            </span>
                            <span class="navi-text">Export</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('medias.show', ['customers', $collection->customer->id]) }}" class="navi-link">
                            <span class="navi-icon">
                                <i class="la la-eye"></i>
                            </span>
                            <span class="navi-text">View Documents</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('debts.create', ['from' => url()->current(), 'customerId' => $collection->customer->id]) }}" class="navi-link">
                            <span class="navi-icon">
                                <i class="la la-plus"></i>
                            </span>
                            <span class="navi-text">Create Debt</span>
                        </a>
                    </li>
                </ul>
                <!--end::Navigation-->
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer</span>
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $collection->customer->id) }}">
                                        @if (!$collection->customer->company)
                                            {{ $collection->customer->personnel_name }}
                                        @else
                                            {{ $collection->customer->company }}
                                        @endif
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Balance</span>
                                </td>
                                <td>
                                    @money($collection->balance ?? 0, 'PHP')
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

@livewire('collection.transaction', ['collectionId' => $collection->id])

@endsection
