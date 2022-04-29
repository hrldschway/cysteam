@extends('layouts.admin')

@section('title', 'Payroll')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="row mb-5">
    <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalPayrollOfheYear ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Running payroll of the year</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-supermarket text-success icon-3x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h3 font-weight-bolder">@money($lastMonthPayroll ?? 0, 'PHP')</div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Last month payroll</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon-tea-cup text-warning icon-3x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h3 font-weight-bolder"></div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Rental</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon2-writing text-primary icon-3x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>
</div>

@livewire('payroll.index')

@endsection
