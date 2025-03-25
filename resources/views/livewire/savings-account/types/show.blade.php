<div>
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">
                    <span class="d-block text-dark font-weight-bolder">{{ $accountType->type_name }}</span>
                    <span class="d-block text-muted mt-2 font-size-sm">Account Type Details</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-light-primary btn-sm font-weight-bold mr-2" wire:click="editAccountType">
                    <i class="la la-edit"></i> Edit
                </button>
                <a href="{{ route('savings-account-types.index') }}" class="btn btn-light btn-sm font-weight-bold">
                    <i class="la la-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <div class="bg-light-primary px-6 py-8 rounded-xl mb-5">
                        <div class="d-flex align-items-center">
                            <span class="symbol symbol-50 symbol-light-primary mr-3">
                                <span class="symbol-label">
                                    <i class="flaticon-coins text-primary"></i>
                                </span>
                            </span>
                            <div>
                                <span class="text-dark-75 font-weight-bold font-size-h6 d-block">Interest Rate</span>
                                <span class="text-primary font-weight-bold font-size-h3">{{ number_format($accountType->interest_rate, 2) }}%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-light-info px-6 py-8 rounded-xl mb-5">
                        <div class="d-flex align-items-center">
                            <span class="symbol symbol-50 symbol-light-info mr-3">
                                <span class="symbol-label">
                                    <i class="flaticon-price-tag text-info"></i>
                                </span>
                            </span>
                            <div>
                                <span class="text-dark-75 font-weight-bold font-size-h6 d-block">Minimum Balance</span>
                                <span class="text-info font-weight-bold font-size-h3">@money($accountType->minimum_balance, 'PHP')</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card card-custom card-stretch gutter-b">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bolder text-dark">Features & Benefits</h3>
                        </div>
                        <div class="card-body pt-2">
                            @if($accountType->other_features)
                                <div class="mb-6">
                                    {!! nl2br(e($accountType->other_features)) !!}
                                </div>
                            @else
                                <div class="text-muted">No additional features specified</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Usage Statistics -->
            <div class="separator separator-dashed my-8"></div>
            
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="font-weight-bold mb-6">Usage Statistics</h3>
                    
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card card-custom bg-light-success gutter-b">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="mr-2">
                                        <h3 class="font-weight-bolder">{{ $accountType->accounts_count ?? 0 }}</h3>
                                        <div class="text-dark-75 font-weight-bold mt-3">Active Accounts</div>
                                    </div>
                                    <span class="symbol symbol-50">
                                        <span class="symbol-label bg-white">
                                            <i class="flaticon-users text-success icon-lg"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card card-custom bg-light-primary gutter-b">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="mr-2">
                                        <h3 class="font-weight-bolder">@money($totalBalance, 'PHP')</h3>
                                        <div class="text-dark-75 font-weight-bold mt-3">Total Balances</div>
                                    </div>
                                    <span class="symbol symbol-50">
                                        <span class="symbol-label bg-white">
                                            <i class="flaticon-piggy-bank text-primary icon-lg"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card card-custom bg-light-warning gutter-b">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="mr-2">
                                        <h3 class="font-weight-bolder">@money($avgBalance, 'PHP')</h3>
                                        <div class="text-dark-75 font-weight-bold mt-3">Average Balance</div>
                                    </div>
                                    <span class="symbol symbol-50">
                                        <span class="symbol-label bg-white">
                                            <i class="flaticon-statistics text-warning icon-lg"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
