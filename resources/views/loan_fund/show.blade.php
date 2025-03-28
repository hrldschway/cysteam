@extends('layouts.admin')

@section('title', 'Loan Fund Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loanFunds.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Loan Fund Details</span>
    </li>
@endsection

@section('content')
    <!-- Fund Statistics Cards -->
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bg-primary gutter-b">
                <div class="card-body">
                    <span class="svg-icon svg-icon-white svg-icon-3x">
                        <i class="fas fa-dollar-sign text-white"></i>
                    </span>
                    <div class="text-white font-weight-bolder font-size-h2 mt-2">@money($loanFund->total_amount, 'PHP')</div>
                    <div class="text-white font-weight-bold mt-1">Total Fund Amount</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card-custom bg-success gutter-b">
                <div class="card-body">
                    <span class="svg-icon svg-icon-white svg-icon-3x">
                        <i class="fas fa-hand-holding-usd text-white"></i>
                    </span>
                    <div class="text-white font-weight-bolder font-size-h2 mt-2">@money($loanFund->available_amount, 'PHP')</div>
                    <div class="text-white font-weight-bold mt-1">Available Amount</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card-custom bg-warning gutter-b">
                <div class="card-body">
                    <span class="svg-icon svg-icon-white svg-icon-3x">
                        <i class="fas fa-chart-pie text-white"></i>
                    </span>
                    <div class="text-white font-weight-bolder font-size-h2 mt-2">{{ number_format(($loanFund->available_amount / max($loanFund->total_amount, 1)) * 100, 1) }}%</div>
                    <div class="text-white font-weight-bold mt-1">Fund Utilization</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fund Progress -->
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">Fund Utilization</h3>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span class="font-weight-bold text-dark">Available: @money($loanFund->available_amount, 'PHP')</span>
                <span class="font-weight-bold text-dark">Total: @money($loanFund->total_amount, 'PHP')</span>
            </div>
            <div class="progress">
                @php $utilizationPercent = ($loanFund->available_amount / max($loanFund->total_amount, 1)) * 100; @endphp
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $utilizationPercent }}%" aria-valuenow="{{ $utilizationPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>

    <!-- Fund Details -->
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    <i class="fas fa-info-circle text-primary mr-2"></i>
                    Loan Fund Details
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="dropdown dropdown-inline">
                    <button type="button" class="btn btn-light-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog"></i> Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#"><i class="fas fa-plus-circle text-success"></i> Add Funds</a>
                        <a class="dropdown-item" href="#"><i class="fas fa-file-export text-primary"></i> Export Report</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-hover table-bordered table-head-custom dataTable no-footer dtr-inline text-left">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;" class="bg-light">
                                        <span class="text-dark font-weight-bold"><i class="fas fa-tag text-muted mr-2"></i> Name</span>
                                    </td>
                                    <td>
                                        <span class="font-size-lg">{{ $loanFund->name }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;" class="bg-light">
                                        <span class="text-dark font-weight-bold"><i class="fas fa-user text-muted mr-2"></i> User</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $loanFund->user_id) }}" class="text-primary font-weight-bold">
                                            {{ $loanFund->user->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;" class="bg-light">
                                        <span class="text-dark font-weight-bold"><i class="fas fa-dollar-sign text-muted mr-2"></i> Total Amount</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-dark">@money($loanFund->total_amount, 'PHP')</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;" class="bg-light">
                                        <span class="text-dark font-weight-bold"><i class="fas fa-hand-holding-usd text-muted mr-2"></i> Available Amount</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-success">@money($loanFund->available_amount, 'PHP')</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('loan-funds.transactions.index', ['loanFundId' => $loanFund->id])
@endsection
