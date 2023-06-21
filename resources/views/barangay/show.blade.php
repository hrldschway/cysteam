@extends('layouts.admin')

@section('title', 'Show Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('barangays.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Barangay Details</span>
    </li>
@endsection

@section('content')
<!--begin::Customer Customer Category-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Barangay Details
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
                                    <span class="text-muted">Municipality</span>
                                </td>
                                <td>
                                    @if($barangay->municipality)
                                        <a href="{{ route('municipalities.show', $barangay->municipality->id) }}">
                                            {{ $barangay->municipality->name }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Name</span>
                                </td>
                                <td>
                                    {{ $barangay->name }}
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
<!--end::Customer Category-->

@endsection
