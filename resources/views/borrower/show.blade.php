@extends('layouts.admin')

@section('title', 'Show Borrower')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Borrower Details</a>
    </li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Borrower Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <a href="{{ route('borrowers.edit', $borrower->id) }}"
                            class="btn btn-primary font-weight-bolder btn-sm">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>
                        <!--end::Button-->
                    </div>
                </div>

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
                                                <span class="text-muted"> Borrowers Name</span>
                                            </td>
                                            <td>
                                                {{ $borrower->customer->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Mobile Number</span>
                                            </td>
                                            <td>
                                                {{ $borrower->mobile_number }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Email</span>
                                            </td>
                                            <td>
                                                {{ $borrower->email }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Landline Number</span>
                                            </td>
                                            <td>
                                                {{ $borrower->landline_number }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Birthday</span>
                                            </td>
                                            <td>
                                                {{ $borrower->date_of_birth }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Working Status</span>
                                            </td>
                                            <td>
                                                {{ $borrower->working_status }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Description</span>
                                            </td>
                                            <td>
                                                {{ $borrower->description }}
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
        </div>
    </div>
    <!--end::Card-->

    @livewire('loans.loan-index', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-loans'))

    @livewire('borrowers.collateral', ['borrowerId' => $borrower->id])

@endsection
