@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payables</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transactions</a>
    </li>
@endsection

@section('content')
<div>
    <div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end">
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
                            <a href="#" 
                                class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-download"></i>
                                </span>
                                <span class="navi-text">Export</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-eye"></i>
                                </span>
                                <span class="navi-text">View Documents</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('accountPayables.create') }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-plus"></i>
                                </span>
                                <span class="navi-text">Create Payable</span>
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
                                        <span class="text-muted"> Partner</span>
                                    </td>
                                    <td>
                                        Hanzam Jude
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Balance</span>
                                    </td>
                                    <td>
                                        ₱450,000.00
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
            <div class="card-toolbar d-flex justify-content-end align-items-center col-md-6">
                <div class="col-md-8">
                    <div wire:ignore>
                        <div class="input-group">
                            <select 
                            wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                <option value="payment">Payment</option>
                                <option value="unpaid">Unpaid</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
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
                                    <th>Transaction</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th>Due Date At</th>
                                    <th>Created At</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Payment</td>
                                    <td>₱450,000.00</td>
                                    <td>₱4,550,000.00</td>
                                    <td>July 29, 2021</td>
                                    <td>July 5, 2021</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-receipt"></i></span>
                                                            <span class="navi-text">View Receipt</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="{{ Route('disbursements.create') }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-credit-card"></i></span>
                                                            <span class="navi-text">Make Disbursement</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-history"></i></span>
                                                            <span class="navi-text">History</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                            <span class="navi-text">Set Due Date</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection