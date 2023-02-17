<div class="row">
    <div class="col-lg-6">
      <div class="card card-custom bg-gray-100 card-stretch gutter-b">
        <div class="card-header border-0 bg-danger py-5">
          <h3 class="card-title font-weight-bolder text-white">Outstanding Open Loans Statistics</h3>
        </div>
        <div class="card-body p-0 position-relative overflow-hidden">
          <div id="kt_mixed_widget_1_chart" class="card-rounded-bottom bg-danger" style="height: 75px; min-height: 75px;">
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
          <div class="col-6">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center mr-2">
                    <div>
                        <i class="flaticon-interface-4 text-warning font-size-h5"></i>
                        <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Processing Loans</span>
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
                    {{ $processingLoans }}
                </div>
              </div>
            </div>
    
            <div class="border-top mb-3"></div>
    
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
                        <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Borrowers</span>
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
                    {{ $totalBorrowers }}
                </div>
              </div>
      
              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center ml-5 mr-2">
                    <div>
                        <i class="flaticon2-arrow text-dark font-size-h6"></i>
                        <span class="font-size-h6 text-dark-75 primary font-weight-normal">Active</span>
                    </div>
                </div>
                <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                    {{ $activeBorrowers }}
                </div>
              </div>

              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center ml-5 mr-2">
                    <div>
                        <i class="flaticon2-arrow text-dark font-size-h6"></i>
                        <span class="font-size-h6 text-dark-75 primary font-weight-normal">Fully Paid</span>
                    </div>
                </div>
                <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                    {{ $fullyPaidBorrowers }}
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
                        <span class="font-size-h6 text-dark-75 primary font-weight-normal">Last 3 Months</span>
                    </div>
                </div>
                <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                    {{ $newBorrowersLastThreeMonths }}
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