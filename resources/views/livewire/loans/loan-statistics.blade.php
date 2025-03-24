<div>
    <div class="card card-custom">
        <div class="card-body">
            <div class="col-md-12 px-0 d-flex">
                <div class="col-md-6 pl-0 d-flex flex-col pb-3 pr-2">
                    <div class="bg-light-primary py-3 px-6 rounded-md">
                        <!--begin::Body-->
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-col">
                                <span class="card-title font-weight-bolder text-primary font-size-h4 mb-0 d-block">
                                    @money($loan->amount, 'PHP')
                                </span>
                                <span class="font-weight-bold text-primary font-size-sm">
                                    Principal Amount
                                </span>
                            </div>
                        </div>
                        <!--end::Body-->
                    </div>
                </div>
                <div class="col-md-6 pr-0 d-flex flex-col pb-3 pl-2">
                    <div class="bg-light-success py-3 px-6 rounded-md">
                        <!--begin::Body-->
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-col">
                                <span class="card-title font-weight-bolder text-success font-size-h4 mb-0 d-block">
                                    @if ($this->getTotalPrincipalPayment($loan->id) != 0)
                                        @money($loan->amortizationSchedules->sum('principal_amount') - $this->getTotalPrincipalPayment($loan->id), 'PHP')
                                    @else
                                        @money($loan->amount - $loan->paid_principal_amount, 'PHP')
                                    @endif
                                </span>
                                <span class="font-weight-bold text-success font-size-sm">
                                    Balance
                                </span>
                            </div>
                        </div>
                        <!--end::Body-->
                    </div>
                </div>
            </div>
            <div class="col-md-12 px-0 d-flex pb-3">
                <div class="col-md-4 pl-0">
                    <div class="bg-light-secondary py-3 px-6 rounded-md">
                        <span class="text-lg text-dark-50 font-weight-bold">
                            Interest
                        </span>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex flex-col">
                                <span class="text-dark-75 font-weight-bold text-md">
                                    @money($loan->total_interest, 'PHP')
                                </span>
                                <span class="text-dark-50 text-sm">
                                    Total
                                </span>
                            </div>
                            <div class="d-flex flex-col">
                                <span class="text-dark-75 font-weight-bold text-md">
                                    @money($loan->total_interest - $totalInterestAmountPaid, 'PHP')
                                </span>
                                <span class="text-dark-50 text-sm">
                                    Balance
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-0">
                    <div class="bg-light-secondary py-3 px-6 rounded-md">
                        <span class="text-lg text-dark-50 font-weight-bold">
                            VAT
                        </span>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex flex-col">
                                <span class="text-dark-75 font-weight-bold text-md">
                                    @money($loan->total_vat, 'PHP')
                                </span>
                                <span class="text-dark-50 text-sm">
                                    Total
                                </span>
                            </div>
                            <div class="d-flex flex-col">
                                <span class="text-dark-75 font-weight-bold text-md">
                                    @money($loan->vat_balance_amount, 'PHP')
                                </span>
                                <span class="text-dark-50 text-sm">
                                    Balance
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="col-md-2 pr-0">
                    <div
                        class="card card-custom card-stretch w-100 d-flex justify-content-center align-items-center bg-light-warning rounded-md">
                        <div class="d-flex flex-col align-items-center line-height-md">
                            <span class="card-title font-weight-bolder text-warning font-size-h1 mb-0 d-block">
                                {{ floatval($loan->interest_rate) }}%
                            </span>
                            <span class="font-weight-bold text-warning font-size-xs">
                                Interest Rate
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 pr-0">
                    <div
                        class="card card-custom card-stretch w-100 d-flex justify-content-center align-items-center bg-light-warning rounded-md">
                        <div class="d-flex flex-col align-items-center line-height-md">
                            <span class="card-title font-weight-bolder text-warning font-size-h1 mb-0 d-block">
                                {{ floatval($loan->terms) }}
                            </span>
                            <span class="font-weight-bold text-warning font-size-xs">
                                Months
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 d-flex px-0 pb-3">
                <div class="col-md-6 pl-0 pr-2">
                    <div class="d-flex flex-col">
                        <div class="pl-0 d-flex flex-col pb-3 pr-0">
                            <div class="bg-light-danger py-3 px-6 rounded-md">
                                <!--begin::Body-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex flex-col">
                                        <span
                                            class="card-title font-weight-bolder text-danger font-size-h4 mb-0 d-block">
                                            @if ($loan->state == 'Fully Paid')
                                                @money(0, 'PHP')
                                            @else
                                                @money($totalAmountPayable - $totalAmountPayment, 'PHP')
                                            @endif

                                        </span>
                                        <span class="font-weight-bold text-danger font-size-sm">
                                            Running Balance
                                        </span>
                                    </div>
                                </div>
                                <!--end::Body-->
                            </div>
                        </div>

                        <div class="pl-0 d-flex flex-col pb-3 pr-0">
                            <div class="bg-light-warning py-3 px-6 rounded-md">
                                <!--begin::Body-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex flex-col">
                                        <span
                                            class="card-title font-weight-bolder text-warning font-size-h4 mb-0 d-block">
                                            @money($totalPenaltyAmountPaid ?? 0, 'PHP')
                                        </span>
                                        <span class="font-weight-bold text-warning font-size-sm">
                                            Loan Penalty Paid
                                        </span>
                                    </div>
                                </div>
                                <!--end::Body-->
                            </div>
                        </div>

                        @if ($nextDueDate || ($loan->loanApplication && $loan->loanApplication->released_date) || $maturityDate)
                            <div class="bg-light-info py-3 px-6 rounded-md">
                                @if ($nextDueDate)
                                    <div class="d-flex flex-col mb-2">
                                        <span class="card-title font-weight-bolder text-info font-size-h5 mb-0 d-block">
                                            {{ date('F j, Y', strtotime($nextDueDate)) }}
                                        </span>
                                        <span class="font-weight-bold text-info font-size-sm">
                                            Amortization Due Date
                                        </span>
                                    </div>

                                    <div class="border-top mb-2 border-light"></div>
                                @endif

                                @if ($loan->loanApplication && $loan->loanApplication->released_date)
                                    <div class="d-flex flex-col">
                                        <span
                                            class="card-title font-weight-bolder text-warning font-size-h5 mb-0 d-block">
                                            {{ date('F j, Y', strtotime($loan->loanApplication->released_date)) }}
                                        </span>
                                        <span class="font-weight-bold text-warning font-size-sm">
                                            Released Date
                                        </span>
                                    </div>
                                @endif

                                @if ($maturityDate)
                                    <div class="border-top my-2 border-light"></div>
                                    <div class="d-flex flex-col">
                                        <span
                                            class="card-title font-weight-bolder text-secondary font-size-h5 mb-0 d-block">
                                            {{ date('F j, Y', strtotime($maturityDate)) }}
                                        </span>
                                        <span class="font-weight-bold text-secondary font-size-sm">
                                            Maturity Date
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6 pr-0 pl-2">
                    <div class="card card-custom">
                        <div class="card-body d-flex flex-column">
                            @include('livewire.loans.widgets.loan-progress-chart')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
