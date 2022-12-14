@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-5">
  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class="text-center text-black-50 font-size-h4 font-weight-bold">Borrowers</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">{{ $totalBorrowers }}</span>
              <span class="font-weight-bold text-xl">-Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">2</span>
              <span class="font-weight-bold text-xl">-Active</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">2</span>
              <span class="font-weight-bold text-xl">-Fully Paid</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon2-user text-success icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class="text-center text-black-50 font-size-h6 font-weight-bold">Principal Released</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">200,123</span>
              <span class="font-weight-bold text-xl">- Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">200,123</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">200,123</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon2-graphic text-warning icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class=" text-center text-black-50 font-size-h6 font-weight-bold">Collection incl. Deductable Fees</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-notepad text-primary icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class=" text-center text-black-50 font-size-h6 font-weight-bold">New Borrowers with First Loan</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- Last 3 Months</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">0</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-user-ok text-primary icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mb-5">
  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div>
            <div class="text-black-50 font-size-h6 font-weight-bold">Total Outstanding Open Loans</div>
            <div class="font-size-h3 font-weight-bolder">12,131</div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-calendar-with-a-clock-time-tools text-primary icon-3x"></i>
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
            <div class="text-black-50 font-size-h6 font-weight-bold">Principal Outstanding Loans</div>
            <div class="font-size-h3 font-weight-bolder">12,123</div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-calendar-with-a-clock-time-tools text-primary icon-3x"></i>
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
            <div class="text-black-50 font-size-h6 font-weight-bold">Interest Outstanding Open Loans</div>
            <div class="font-size-h3 font-weight-bolder">131</div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon2-percentage text-primary icon-3x"></i>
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
            <div class="text-black-50 font-size-h6 font-weight-bold">Fee Outstanding Open Loans</div>
            <div class="font-size-h3 font-weight-bolder">0</div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-calendar-with-a-clock-time-tools text-primary icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mb-5">
    <div class="col-xl-3">
      <div class="card card-custom card-stretch">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <div class="text-black-50 font-size-h6 font-weight-bold">Penalty Outstanding Open Loans</div>
              <div class="font-size-h3 font-weight-bolder">0</div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-calendar-with-a-clock-time-tools text-primary icon-3x"></i>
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
              <div class="text-black-50 font-size-h6 font-weight-bold">Processing Loans</div>
              <div class="font-size-h3 font-weight-bolder">0</div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-interface-4 text-warning icon-3x"></i>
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
                <div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Open Loans</div>
                    <div>
                      <span class="font-weight-bold text-xl">1</span>
                      <span class="font-weight-bold text-xl">- Total</span>
                    </div>
                    <div>
                      <span class="font-weight-bold text-xl">0</span>
                      <span class="font-weight-bold text-xl">- Released this Month</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon2-writing text-primary icon-3x"></i>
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
                <div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Fully Paid Loans</div>
                    <div>
                    <span class="font-weight-bold text-xl">1</span>
                    <span class="font-weight-bold text-xl">- This Year</span>
                    </div>
                    <div>
                    <span class="font-weight-bold text-xl">1</span>
                    <span class="font-weight-bold text-xl">- This Month</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon2-correct text-success icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-xl-3">
      <div class="card card-custom card-stretch">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
                <div class="text-black-50 font-size-h6 font-weight-bold">Default Loans</div>
                <div>
                    <span class="font-weight-bold text-xl">0</span>
                    <span class="font-weight-bold text-xl">- This Year</span>
                </div>
                <div>
                    <span class="font-weight-bold text-xl">0</span>
                    <span class="font-weight-bold text-xl">- This Month</span>
                </div>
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
                <div class="text-black-50 font-size-h6 font-weight-bold">Denied Loans</div>
                <div>
                    <span class="font-weight-bold text-xl">0</span>
                    <span class="font-weight-bold text-xl">- This Year</span>
                </div>
                <div>
                    <span class="font-weight-bold text-xl">0</span>
                    <span class="font-weight-bold text-xl">- This Month</span>
                </div>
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
                <div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Not Taken Up Loans</div>
                    <div>
                        <span class="font-weight-bold text-xl">0</span>
                        <span class="font-weight-bold text-xl">- This Year</span>
                    </div>
                    <div>
                        <span class="font-weight-bold text-xl">0</span>
                        <span class="font-weight-bold text-xl">- This Month</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-information text-primary icon-3x"></i>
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
                <div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Restructed Loans</div>
                    <div>
                        <span class="font-weight-bold text-xl">0</span>
                        <span class="font-weight-bold text-xl">- Released This Year</span>
                    </div>
                    <div>
                        <span class="font-weight-bold text-xl">0</span>
                        <span class="font-weight-bold text-xl">- Released This Month</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-notes text-primary icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

@include('lending_dashboard.charts')
@endsection
