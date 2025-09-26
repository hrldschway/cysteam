@extends('layouts.admin')

@section('title', 'Dashboard')

@section('showDateFilterOnly', true)

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">
        Portfolio
    </a>
</li>
@endsection

@section('content')
<div class="mb-5">
    <div class="row">
        <div class="{{ $columnWidth }}">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }}); background-color: #0170BF">
                <div class="card-body px-8 py-5 d-flex flex-col rounded-md justify-content-between flex-wrap">
                    <div class="d-flex flex-col line-height-md mb-3">
                        <span class="font-weight-bolder font-size-h2 mb-0 text-white">@money($totalLoanReleases ?? 0, 'PHP')</span>
                        <div class="text-white font-size-md font-weight-bold">Total Loan Release</div>
                    </div>
                    <div>
                        <a href="{{ route('lendingDashboards.loanReleases', 
                            ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" 
                            class="btn btn-sm text-dark-75 btn-white">
                            VIEW
                            <i class="la la-arrow-right text-dark-75"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @if (config('modules.loan_fund'))
            <div class="{{ $columnWidth }}">
                <div class="card card-custom bg-success bgi-no-repeat gutter-b"
                    style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                    <div class="card-body px-8 py-5 d-flex flex-col rounded-md justify-content-between flex-wrap">
                        <div class="d-flex flex-col line-height-md mb-3">
                            <span class="font-weight-bolder font-size-h2 mb-0 text-dark-75">@money($totalLoanFunds, 'PHP')</span>
                            <span class="text-dark-75 font-size-md font-weight-bold">Total Loan Funds</span>
                        </div>
                        <div>
                            <a href="{{ route('loanFunds.index', 
                                ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" 
                                class="btn btn-sm text-dark-75 btn-white">
                                VIEW
                                <i class="la la-arrow-right text-dark-75"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
		@endif
    @if(config('modules.savings_accounts'))
            <div class="{{ $columnWidth }}">
                <div class="card card-custom bg-warning bgi-no-repeat gutter-b"
                    style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                    <div class="card-body px-8 py-5 d-flex flex-col rounded-md justify-content-between flex-wrap">
                        <div class="d-flex flex-col line-height-md mb-3">
                            <span class="font-weight-bolder font-size-h2 mb-0 text-dark-75">@money($totalSavingsAccountCurrentBalance, 'PHP')</span>
                            <span class="text-dark-75 font-size-md font-weight-bold">Total Savings Accounts Balance</span>
                        </div>
                        <div>
                            <a href="{{ route('savings-accounts.index', 
                                ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" 
                                class="btn btn-sm text-dark-75 btn-white">
                                VIEW 
                                <i class="la la-arrow-right text-dark-75"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div> 
        @endif
    </div>

    <div class="row gutter-b">
        <div class="col-md-6">
            <div class="card card-custom card-stretch">
                <div class="card-header border-0">
                    <div class="card-title">
                        <div class="card-label">
                            <div class="font-weight-bolder">Collections</div>
                        </div>
                    </div>
                </div>
                <div class="card-body d-flex flex-column pt-0">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/6ada0cb0-4c68-4ef2-9bdc-f83c2f6c6857/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalPrincipalAmount, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Principal</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'principal', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/fb9f01f7-fa7f-49d1-8402-d0d894192f71/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalInterestAmount, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Interest</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'interest', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/10156b1a-2403-41ff-a3a3-2c4915ebf1a0/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalVatAmount, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">VAT</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'vat', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/d3f87322-c225-4f80-abbb-606dea0da129/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalProcessingFee, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Processing Fee</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.processingFees', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/bf3b47e6-d491-4c46-8d16-1e134306cffe/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalPenaltyCollected, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Penalty</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'penalty', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/6e489cfe-cd59-4a6b-b402-f4aebd7e7f75/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalCollected, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Total</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'All', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom card-stretch">
                <div class="card-header border-0">
                    <div class="card-title">
                        <div class="card-label">
                            <div class="font-weight-bolder">Receivables</div>
                        </div>
                    </div>
                </div>
                <div class="card-body d-flex flex-column pt-0">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/6ada0cb0-4c68-4ef2-9bdc-f83c2f6c6857/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($principalOutstandingOpenLoans, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Principal</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/fb9f01f7-fa7f-49d1-8402-d0d894192f71/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($interestOutstandingOpenLoans, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Interest</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/10156b1a-2403-41ff-a3a3-2c4915ebf1a0/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalVatOpenLoans, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">VAT</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/bf3b47e6-d491-4c46-8d16-1e134306cffe/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalPenalty, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Penalty</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.receivablePenalties', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-5">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                    <div class="symbol-label">
                                        <img src="https://ucarecdn.com/6e489cfe-cd59-4a6b-b402-f4aebd7e7f75/" alt="" class="h-50">
                                    </div>
                                </div>
                                <div>
                                    <a href="#" class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">@money($totalReceivables, 'PHP')</a>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">Total</div>
                                </div>
                            </div>
                            <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" target="_blank" 
                                class="btn btn-icon btn-light btn-sm">
                                <span class="svg-icon svg-icon-success">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000)" x="11" y="5" width="2" height="14" rx="1"></rect>
                                                <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row gutter-b">
    <div class="col-md-12">
        <div class="card card-custom">
            <div class="card-body px-8 py-5 d-flex align-items-center rounded-md justify-content-between flex-wrap">
                <div class="mr-2">
                    <span class="font-weight-bolder font-size-h2 mb-0 text-dark-75">{{ formattedNumber($totalProcessingLoans) }}</span>
                    <div class="text-dark-75 font-size-md font-weight-bold">Total <span class="text-warning">Processing</span> Loans</div>
                </div>
                <a href="{{ route('loans.processingLoans', 
                    ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" 
                    class="btn btn-sm font-weight-bold btn-primary">
                    View Processing Loans
                </a>
            </div>
        </div>
    </div> 
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Loans Released</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="loans_release_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Principal Collection</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="principal_collection_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Interest Collection</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="interest_collection_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Vat Collection</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="vat_collection_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Penalty Collection</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="penalty_collection_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-12">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Expenses</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <div>
                <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" id="list-4-tab" data-toggle="tab" href="#list-5" role="tab" aria-controls="list-4" aria-selected="false">List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="chart-4-tab" data-toggle="tab" href="#chart-5" role="tab" aria-controls="chart-4" aria-selected="true">Graph</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-5">
                    <div class="row px-10">
                        <div class="col-md-12 table-responsive">
                            @if($expenseDistributions->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                <thead>
                                    <tr class="d-flex border-bottom justify-content-between">
                                        <th class="border-0">Expense Category</th>
                                        <th class="border-0">Expenses</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($expenseDistributions as $expenseDistribution)
                                    <tr class="d-flex align-items-center justify-content-between">
                                        <td class="d-flex align-items-center p-1 border-bottom-0">
                                            @if ($expenseDistribution->accountTitle)
                                            <div class="symbol symbol-30 mr-3 symbol-light-success">
                                                <div class="symbol-label">
                                                    {{ strToUpper(substr($expenseDistribution->accountTitle->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <span class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $expenseDistribution->accountTitle->name}}</span>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="p-1 border-bottom-0">
                                            <div class=" font-weight-bold text-dark-50 font-size-base">
                                                @money($expenseDistribution->amount ?? 0, 'PHP')
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif

                            @if(method_exists($expenseDistributions, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $expenseDistributions->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-5">
                    <div id="expenses_report_chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chart = new Chartisan({
        el: '#loans_release_chart'
        , url: "@chart('loans_release_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#1BC5BD'])
            .datasets([{
                type: 'line'
                , smooth: false
                , lineStyle: {
                    width: 2
                }
                , symbolSize: 7
                , animationEasing: 'cubicInOut'
                , areaStyle: {
                    opacity: 0.8
                    , color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                        offset: 0
                        , color: 'rgba(201,247,245, .9)'
                    }, {
                        offset: 1
                        , color: 'rgba(201,247,245, .9)'
                    }])
                }
            }, ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart3 = new Chartisan({
        el: '#principal_collection_chart'
        , url: "@chart('principal_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#A5A5FF'])
            .datasets([{
                type: 'line'
                , smooth: false
                , lineStyle: {
                    width: 2
                }
                , symbolSize: 7
                , animationEasing: 'cubicInOut'
                , areaStyle: {
                    opacity: 0.8
                    , color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                        offset: 0
                        , color: 'rgba(225,240,255, .9)'
                    }, {
                        offset: 1
                        , color: 'rgba(225,240,255, .9)'
                    }])
                }
            }, ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart4 = new Chartisan({
        el: '#interest_collection_chart'
        , url: "@chart('interest_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#FFB900'])
            .datasets([{
                type: 'line'
                , smooth: false
                , lineStyle: {
                    width: 2
                }
                , symbolSize: 7
                , animationEasing: 'cubicInOut'
                , areaStyle: {
                    opacity: 0.8
                    , color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                        offset: 0
                        , color: 'rgba(255,244,222, .9)'
                    }, {
                        offset: 1
                        , color: 'rgba(255,244,222, .9)'
                    }])
                }
            }, ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart5 = new Chartisan({
        el: '#vat_collection_chart'
        , url: "@chart('vat_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#8984FD'])
            .datasets([{
                type: 'line'
                , smooth: false
                , lineStyle: {
                    width: 2
                }
                , symbolSize: 7
                , animationEasing: 'cubicInOut'
                , areaStyle: {
                    opacity: 0.8
                    , color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                        offset: 0
                        , color: 'rgba(238,229,255, .9)'
                    }, {
                        offset: 1
                        , color: 'rgba(238,229,255, .9)'
                    }])
                }
            }, ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart6 = new Chartisan({
        el: '#penalty_collection_chart'
        , url: "@chart('penalty_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#F75360'])
            .datasets([{
                type: 'line'
                , smooth: false
                , lineStyle: {
                    width: 2
                }
                , symbolSize: 7
                , animationEasing: 'cubicInOut'
                , areaStyle: {
                    opacity: 0.8
                    , color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                        offset: 0
                        , color: 'rgba(255,226,229, .9)'
                    }, {
                        offset: 1
                        , color: 'rgba(255,226,229, .9)'
                    }])
                }
            }, ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart7 = new Chartisan({
        el: '#expenses_report_chart'
        , url: "@chart('expenses_report_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}"
        , hooks: new ChartisanHooks()
            .colors(['#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE', '#FFC8A2', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9'
                , '#FCB9AA', '#FFDBCC', '#ECEAE4', '#A2E1DB', '#55CBCD'
            ])
            .datasets([{
                type: 'pie'
                , radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

</script>
@endpush
