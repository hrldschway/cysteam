@extends('layouts.admin')

@section('title', 'Dashboard')
@section('showDateFilterWithYear', true)
@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            Accounts Overview
        </a>
    </li>
@endsection
@section('content')
<div class="row mb-5">
    <div class="col-xl-4">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalAccount }}</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Total Accounts</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-user text-primary icon-3x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>

  <div class="col-xl-4">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h3 font-weight-bolder">{{ $totalActiveAccount }}</div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Active Accounts</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon2-user text-warning icon-3x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h3 font-weight-bolder">{{ $totalClosedAccount }}</div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Closed Accounts</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon2-user text-success icon-3x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-6">
      <div class="card card-custom bg-gray-100 card-stretch gutter-b">
        <div class="card-header border-0 bg-primary py-5">
          <h3 class="card-title font-weight-bolder text-white">Outstanding Open Loans Statistics</h3>
        </div>
        <div class="card-body p-0 position-relative overflow-hidden">
          <div id="kt_mixed_widget_1_chart" class="card-rounded-bottom bg-primary" style="height: 50px; min-height: 50px;">
            <div id="apexcharts9hjo6uso" class="apexcharts-canvas apexcharts9hjo6uso apexcharts-theme-light" style="width: 334px; height: 200px;">
                <div class="apexcharts-yaxistooltip-text"></div>
            </div>
          </div>
          <div class="card-spacer mt-n25">
            <div class="row m-0">
              <div class="col bg-light-warning px-6 py-8 rounded-xl mr-7 mb-5">
                <span class="text-warning font-weight-bold text-xl d-block my-2">
                  @money($totalOutstandingOpenLoans ?? 0, 'PHP')
                </span>
                <a href="#" class="text-warning font-weight-bold text-md">Total Outstanding Open Loans</a>
              </div>
              <div class="col bg-light-primary px-6 py-8 rounded-xl mb-5">
                <span class="text-primary font-weight-bold text-xl d-block my-2">
                  @money($principalOutstandingOpenLoans ?? 0, 'PHP')
                </span>
                <a href="#" class="text-primary font-weight-bold text-md mt-2">Principal Outstanding Open Loans</a>
              </div>
            </div>
            <div class="row m-0">
              <div class="col bg-light-danger px-6 py-8 rounded-xl mr-7 mb-5">
                <span class="text-danger font-weight-bold text-xl d-block my-2">
                  @money($interestOutstandingOpenLoans ?? 0, 'PHP')
                </span>
                <a href="#" class="text-danger font-weight-bold text-md mt-2">Interest Outstanding Open Loans</a>
              </div>
              <div class="col bg-light-success px-6 py-8 rounded-xl mb-5">
                <span class="text-success font-weight-bold text-xl d-block my-2">
                  @money($feeOutsdandingOpenLoans ?? 0, 'PHP')
                </span>
                <a href="#" class="text-success font-weight-bold text-md mt-2">Fees Outstanding Open Loans</a>
              </div>
            </div>
            <div class="row m-0">
              <div class="col bg-light-dark px-6 py-8 rounded-xl">
                <span class="text-dark font-weight-bold text-xl d-block my-2">
                  @money($totalPenaltyOutstandingOpenLoans ?? 0, 'PHP')
                </span>
                <a href="#" class="text-dark font-weight-bold text-md mt-2">Penalty Outstanding Open Loans</a>
              </div>
              <div class="col px-6 py-8 mr-7"></div>
            </div>
          </div>
        <div class="resize-triggers"><div class="expand-trigger"><div style="width: 335px; height: 567px;"></div></div><div class="contract-trigger"></div></div></div>
      </div>
  </div>

  <div class="col-lg-6">
        <div class="card card-custom card-stretch gutter-b p-5">
          <div class="flex">
            <div class="col-lg-12"> 
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-writing text-info font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Open Loans</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'open', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $openLoans }}</span>
                    </a>
                  </div>
                </div>
              </div>
      
              <div class="border-top mb-3"></div>
      
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-correct text-success font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Fully Paid Loans</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'fullyPaid', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $fullyPaidLoans }}</span>
                    </a>
                  </div>    
                </div>
              </div>
      
              <div class="border-top mb-3"></div>
      
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="la la-coins text-info font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Default Loans</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'default', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $defaultLoans }}</span>
                    </a>
                  </div>
                </div>
              </div>
    
              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon-tea-cup text-danger font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Rejected Loans</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'rejected', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $deniedLoans }}</span>
                    </a>
                  </div>
                </div>
              </div>

              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-checking text-warning font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Loan Processing</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'processing', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $processingLoans }}</span>
                    </a>
                  </div>
                </div>
              </div>

              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon-information text-primary font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Not Taken Up Loans</span>
                      </div>
                  </div>
                  <div>
                    <a href="{{ route('lendingDashboards.loanStatus', ['selectedFilter' => 'notTaken', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank"
                      class="navi-link cursor-pointer">
                      <i class="flaticon2-arrow text-dark font-size-h6"></i>
                      <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $notTakeUpLoansTotal }}</span>
                    </a>
                  </div>
                </div>
              </div>

              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-user text-primary font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Renewal Account</span>
                      </div>
                  </div>
                  <div>
                    <i class="flaticon2-arrow text-dark font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">0</span>
                  </div>
                </div>
              </div>

              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon-user-ok text-primary font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">New Borrowers with 1st Loan</span>
                      </div>
                  </div>
                  <div>
                    <i class="flaticon2-arrow text-dark font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $newBorrowers }}</span>
                  </div>
                </div>
              </div>

              <div class="border-top mb-3"></div>
              
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-avatar text-danger font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Bad Borrowers</span>
                      </div>
                  </div>
                  <div>
                    <i class="flaticon2-arrow text-dark font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">{{ $badBorrowers }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
</div>
@endsection