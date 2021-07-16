@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('payables.index') }}" class="text-primary">Payable</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Create Disbursement</a>
</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 d-flex">

        <div class="col-md-6">
            <form method="POST" action="{{ route('disbursements.store') }}">
                @csrf
                @include('disbursement._form')

                <div class="form-group row mb-0">
                    <div class="col-md-8 offset-md-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            Create Disbursement
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-label">
                        Transactions List
                    </h5>
                    <div>
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <input type="checkbox" value="" class="form-checkbox h-6 w-6 text-blue-500 mr-3">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2 font-weight-bolder">
                                                            Particulars 1
                                                        </span>
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            Php 50,000
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <input type="checkbox" value="" class="form-checkbox h-6 w-6 text-blue-500 mr-3">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2 font-weight-bolder">
                                                            Particulars 1
                                                        </span>
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            Php 50,000
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <input type="checkbox" value="" class="form-checkbox h-6 w-6 text-blue-500 mr-3">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2 font-weight-bolder">
                                                            Particulars 1
                                                        </span>
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            Php 50,000
                                                        </span>
                                                    </div>
                                                </div>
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
@endsection
