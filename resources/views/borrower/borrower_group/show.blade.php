@extends('layouts.admin')

@section('title', 'Borrower Group')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowerGroups.index') }}" class="text-muted hover:text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Details</span>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Borrower Group Details
            </h3>
        </div>
    </div>
    <div class="card-body pt-0">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Title</span>
                                </td>
                                <td>
                                    {{ $borrowerGroup->title }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> No. of Borrowers</span>
                                </td>
                                <td>
                                    {{ $borrowerGroup->borrowers->count() }} 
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
<!--end::Card-->

@livewire('borrower-groups.borrowers.group-borrowers-index', ['borrowerGroupId' => $borrowerGroup->id])
@endsection
