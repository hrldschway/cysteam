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
    <div class="col-lg-12">
        <div class="card card-custom card-stretch gutter-b p-5">
          <div class="flex">
            <div class="col-6">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon2-writing text-info font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Open Loans</span>
                      </div>
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $openLoans }}
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">Released This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $openLoansReleasedThisMonth}}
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
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $fullyPaidLoansThisYear }}
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $fullyPaidLoansThisMonth }}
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
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $defaultLoansThisYear }}
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $defaultLoansThisMonth }}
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
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $deniedLoansThisYear }}
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $deniedLoansThisMonth }}
                  </div>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div>
                <div class="d-flex align-items-center justify-content-between mt-15 mb-2">
                  <div class="d-flex align-items-center mr-2">
                      <div>
                          <i class="flaticon-information text-primary font-size-h5"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Not Taken Up Loans</span>
                      </div>
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $notTakeUpLoansThisYear }}
                  </div>
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $notTakeUpLoansThisMonth }}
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
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{-- {{ $totalBorrowers }} --}}
                  </div>
                </div>
    
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{-- {{ $fullyPaidBorrowers }} --}}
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
                </div>
        
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Year</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $newBorrowersThisYear }}
                  </div>
                </div>
    
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center ml-5 mr-2">
                      <div>
                          <i class="flaticon2-arrow text-dark font-size-h6"></i>
                          <span class="font-size-h6 text-dark-75 primary font-weight-normal">This Month</span>
                      </div>
                  </div>
                  <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                      {{ $newBorrowersThisMonth }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>
@endsection