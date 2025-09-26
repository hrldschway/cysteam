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
                                <a href="{{ route('customers.show', $borrower->customer_id) }}" class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $borrower->name }}</a>
                                <a href="#" class="text-muted text-sm font-weight-bold">{{ $borrower->company }}</a>
                            </div>
                            <a href="#">
                                <i class="flaticon2-correct text-success font-size-h5"></i>
                            </a>
                        </div>
                        @if($borrower->collectionTransactions->isNotEmpty())
                            <a href="{{ route('collections.transactions', $borrower->customer->id) }}" class="btn btn-sm btn-clean btn-clean d-flex" target="_blank">
                                <span class="svg-icon svg-icon-light-primary svg-icon-nm">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M12.4644661,14.5355339 L9.46446609,14.5355339 C8.91218134,14.5355339 8.46446609,14.9832492 8.46446609,15.5355339 C8.46446609,16.0878187 8.91218134,16.5355339 9.46446609,16.5355339 L12.4644661,16.5355339 L12.4644661,17.5355339 C12.4644661,18.6401034 11.5690356,19.5355339 10.4644661,19.5355339 L6.46446609,19.5355339 C5.35989659,19.5355339 4.46446609,18.6401034 4.46446609,17.5355339 L4.46446609,13.5355339 C4.46446609,12.4309644 5.35989659,11.5355339 6.46446609,11.5355339 L10.4644661,11.5355339 C11.5690356,11.5355339 12.4644661,12.4309644 12.4644661,13.5355339 L12.4644661,14.5355339 Z" fill="#000000" opacity="0.3" transform="translate(8.464466, 15.535534) rotate(-45.000000) translate(-8.464466, -15.535534) "/>
                                            <path d="M11.5355339,9.46446609 L14.5355339,9.46446609 C15.0878187,9.46446609 15.5355339,9.01675084 15.5355339,8.46446609 C15.5355339,7.91218134 15.0878187,7.46446609 14.5355339,7.46446609 L11.5355339,7.46446609 L11.5355339,6.46446609 C11.5355339,5.35989659 12.4309644,4.46446609 13.5355339,4.46446609 L17.5355339,4.46446609 C18.6401034,4.46446609 19.5355339,5.35989659 19.5355339,6.46446609 L19.5355339,10.4644661 C19.5355339,11.5690356 18.6401034,12.4644661 17.5355339,12.4644661 L13.5355339,12.4644661 C12.4309644,12.4644661 11.5355339,11.5690356 11.5355339,10.4644661 L11.5355339,9.46446609 Z" fill="#000000" transform="translate(15.535534, 8.464466) rotate(-45.000000) translate(-15.535534, -8.464466) "/>
                                        </g>
                                    </svg>
                                </span>
                                STATEMENT OF ACCOUNT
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
                        <i class="flaticon2-layers-2 display-4 text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Loan</span>
                        <span class="font-weight-bolder font-size-h5">
                        <span class="text-dark-50 font-weight-bold">@money($totalPrincipalAmount, 'PHP')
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
                        <span class="text-dark-50 font-weight-bold">@money($totalInterestAmount, 'PHP')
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
                @if(config('modules.savings_accounts'))
                    <div class="d-flex align-items-center flex-lg-fill mr-5 mb-2">
                        <span class="mr-4">
                            <i class="flaticon-piggy-bank display-4 text-muted font-weight-bold"></i>
                        </span>
                        <div class="d-flex flex-column text-dark-75">
                            <span class="font-weight-bolder font-size-sm">Total Savings</span>
                            <span class="font-weight-bolder font-size-h5">
                            <span class="text-dark-50 font-weight-bold">@money($totalSavings, 'PHP')
                        </div>
                    </div>
                @endif
                <!--end::Item-->
            </div>
            <!--begin::Items-->
        </div>
    </div>
    <!--end::Card-->
    
    <!-- Add tabs for Loans and Savings Accounts -->
    <div class="card card-custom">
        <div class="card-header card-header-tabs-line">
            <div class="card-toolbar">
                <ul class="nav nav-tabs nav-bold nav-tabs-line">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#loans_tab">
                            <span class="nav-icon">
                                <i class="flaticon2-layers-2"></i>
                            </span>
                            <span class="nav-text">Loans</span>
                        </a>
                    </li>
                    @if(config('modules.savings_accounts'))
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#savings_tab">
                                <span class="nav-icon">
                                    <i class="flaticon-piggy-bank"></i>
                                </span>
                                <span class="nav-text">Savings Accounts</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#transactions_tab">
                            <span class="nav-icon">
                                <i class="flaticon-interface-4"></i>
                            </span>
                            <span class="nav-text">Bank Transactions</span>
                        </a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#comments_tab">
                            <span class="nav-icon">
                                <i class="flaticon-comment"></i>
                            </span>
                            <span class="nav-text">Comments</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#files_tab">
                            <span class="nav-icon">
                                <i class="flaticon-file-2"></i>
                            </span>
                            <span class="nav-text">Files</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="loans_tab" role="tabpanel">
                    @livewire('loans.loan-index', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-loans'))
                </div>
                <div class="tab-pane fade" id="savings_tab" role="tabpanel">
                    @livewire('borrowers.borrower-savings-accounts', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-savings'))
                </div>
				<div class="tab-pane fade" id="transactions_tab" role="tabpanel">
                    @livewire('borrowers.borrower-bank-transactions', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-comments'))
                </div>
				<div class="tab-pane fade" id="comments_tab" role="tabpanel">
                    @livewire('comments.borrower-comments', ['modelId' => $borrower->id, 'modelType' => get_class($borrower)], key('borrower-' . $borrower->id . '-comments'))
                </div>
				<div class="tab-pane fade" id="files_tab" role="tabpanel">
                    @livewire('borrowers.loanfiles-index', ['borrowerId' => $borrower->id], key('borrower-' . $borrower->id . '-comments'))
                </div>
            </div>
        </div>
    </div>
</div>
