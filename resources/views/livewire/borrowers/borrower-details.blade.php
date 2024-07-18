<div>
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <!--begin::Details-->
            <div class="d-flex mb-9">
                <!--begin: Pic-->
                <div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">

                    @if($borrower->image)
                        <a href="{{ $borrower->image }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                            <img src="{{ $borrower->image }}" alt="image" style="
                                max-height: 120px;
                                min-height: 120px;
                                max-width: 120px;
                                min-width: 120px;
                                object-fit: cover;">
                        </a>
                    @else
                        <div class="symbol symbol-50 symbol-lg-120 symbol-primary">
                            <span class="font-size-h1 symbol-label font-weight-boldest">
                                {{ getNameInitials($borrower->name) }}
                            </span>
                        </div>
                    @endif
                    
                </div>
                <!--end::Pic-->
                <!--begin::Info-->
                <div class="flex-grow-1">
                    <!--begin::Title-->
                    <div class="d-flex justify-content-between flex-wrap mt-1">
                        <div class="d-flex mr-3">
                            <div class="d-flex flex-col">
                                <a href="#" class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $borrower->name }}</a>
                                <a href="#" class="text-muted text-sm font-weight-bold">{{ $borrower->company }}</a>
                            </div>
                            <a href="#">
                                <i class="flaticon2-correct text-success font-size-h5"></i>
                            </a>
                        </div>
                        @if($borrower->collectionTransactions->isNotEmpty())
                            <a href="{{ route('collections.transactions', $borrower->customer->id) }}" target="_blank" class="text-dark-75 text-hover-primary mr-lg-8 mr-5 mb-lg-0 mb-2">
                                <u>View Satement of Account</u>
                                <i class="fas fa-external-link-alt ml-1 icon-nm text-dark-75"></i>
                            </a>
                        @endif
                    </div>
                    <!--end::Title-->
                    <!--begin::Content-->
                    <div class="d-flex flex-wrap justify-content-between mt-1">
                        <div class="d-flex flex-column flex-grow-1 pr-8">
                            <div class="d-flex flex-wrap mb-4">
                                @if($borrower->borrower_no)
                                    <span wire:click="$emit('openModal', 'borrowers.update-borrower-number', {{ json_encode(['borrowerId' => $borrower->id]) }})" 
                                        class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2 cursor-pointer">
                                        <i class="flaticon2-user mr-2 font-size-lg"></i>
                                        {{ $borrower->borrower_no }}
                                    </span>
                                @else
                                    <div class="d-flex align-items-center text-dark-50 font-weight-bold mr-lg-8 mb-lg-0 mr-5 mb-2">
                                        <i class="flaticon2-user mr-2 font-size-lg"></i>
                                        <span class="mr-1">{{ $borrower->borrower_prefix }}</span>
                                        <span wire:click="$emit('openModal', 'borrowers.borrower-number-form', {{ json_encode(['borrowerId' => $borrower->id]) }})"
                                            class="label label-primary label-inline font-weight-normal cursor-pointer">Add Borrower Number</span>
                                    </div>
                                @endif 
                                @if($borrower->working_status)
                                    <span class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <i class="flaticon-suitcase mr-2 font-size-lg"></i>
                                        {{ $borrower->working_status }}
                                    </span>
                                @endif
                                @if($borrower->customer->email)
                                    <span class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <i class="flaticon2-new-email mr-2 font-size-lg"></i>
                                        {{ $borrower->customer->email }}
                                    </span>
                                @endif
                                @if($borrower->customer->contact_number)
                                    <span class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <i class="flaticon2-phone mr-2 font-size-lg"></i>
                                        {{ $borrower->customer->contact_number }}
                                    </span>
                                @endif
                                @if($borrower->customer->municipality || $borrower->customer->street || $borrower->customer->barangay)
                                    <span class="text-dark-50 font-weight-bold">
                                        <i class="flaticon2-placeholder mr-2 font-size-lg"></i>
                                        {{ $borrower->address }}
                                    </span>
                                @endif
                            </div>
                            <span class="font-weight-bold text-dark-50">{{ $borrower->description }}</span>
                        </div>
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Info-->
            </div>
            <!--end::Details-->
            <div class="separator separator-solid"></div>
            <!--begin::Items-->
            <div class="d-flex align-items-center flex-wrap mt-8">
                <!--begin::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-piggy-bank display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Loan</span>
                        <span class="font-weight-bolder font-size-h5">
                        <span class="text-dark-50 font-weight-bold">@money($borrower->loans()->sum('amount'), 'PHP')
                    </div>
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-confetti display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Interest</span>
                        <span class="font-weight-bolder font-size-h5">
                        <span class="text-dark-50 font-weight-bold">@money($borrower->loans->sum('total_interest'), 'PHP')
                    </div>
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-pie-chart display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Penalties</span>
                        <span class="font-weight-bolder font-size-h5">
                        <span class="text-dark-50 font-weight-bold">@money($totalLoanPenaltiesAmount, 'PHP')
                    </div>
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-file-2 display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column flex-lg-fill">
                        <span class="text-dark-75 font-weight-bolder font-size-sm">{{ $borrower->loan_files_count }} Files</span>
                        <a href="{{ route('borrowers.borrowerLoanFiles', $borrower->id) }}" target="_blank" class="text-primary font-weight-bolder">View</a>
                    </div>
                </div>
                <!--end::Item-->
                <!--begin::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-interface-4 display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-dark-75 font-weight-bolder font-size-sm">{{ $borrowerBankTransactionsCount }} Bank Transactions</span>
                        <a href="{{ route('borrowers.borrowerBankTransactions', $borrower->id) }}" target="_blank" class="text-primary font-weight-bolder">View</a>
                    </div>
                </div>
                <!--end::Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                    <span class="mr-4">
                        <i class="flaticon-chat-1 display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-dark-75 font-weight-bolder font-size-sm">{{ number_format($borrowerComments ?? 0) }} Comments</span>
                        <a href="{{ route('borrowers.borrowerComments', $borrower->id) }}" target="_blank" class="text-primary font-weight-bolder">View</a>
                    </div>
                </div>
            </div>
            <!--begin::Items-->
        </div>
    </div>
    <!--end::Card-->
    @livewire('loans.loan-index', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-loans'))
</div>
