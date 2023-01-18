@extends('layouts.admin')

@section('title', 'Dashboard')
@section('showDateFilter', true)
@section('content')
<div class="row mb-5">
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class="text-center text-black-200 font-size-h4 font-weight-bold">Total Loan Release</div>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-xl">- Total</span>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon2-graphic text-warning icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class=" text-center text-black-200 font-size-h4 font-weight-bold">Loan Collection</div>
          <div class="d-flex justify-content-between">
            <div>
              <div>
                <span class="font-weight-bold text-xl">Principal -</span>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-xl">Interest -</span>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-xl">Processing Fee -</span>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-xl">Penalty -</span>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-xl">Vat -</span>
                <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-notepad text-primary icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class="text-center text-black-200 font-size-h4 font-weight-bold">Loan Receivables</div>
          <div class="d-flex justify-content-between">
            <div>
                <div>
                  <span class="font-weight-bold text-xl">Total -</span>
                  <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-xl">Principal -</span>
                  <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-xl">Interest -</span>
                  <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-xl">Penalty -</span>
                  <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-xl">Others -</span>
                  <span class="font-weight-bold text-xl">@money('10000' ?? 0, 'PHP')</span>
                </div>
              </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-notepad text-success icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection