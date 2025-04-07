<div>
	<div class="d-flex flex-row row">
		<div class="flex-row-fluid col-lg-12">
			@if(isset($showAmortizationWarning) && $showAmortizationWarning)
				<div class="card card-custom gutter-b" style="border-left: 4px solid #3699FF;">
					<div class="card-body p-4">
						<div class="d-flex align-items-center">
							<div class="symbol symbol-40 symbol-light-primary mr-5">
								<span class="symbol-label">
									<span class="svg-icon svg-icon-lg svg-icon-primary">
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24"/>
												<path d="M12,21 C7.02943725,21 3,16.9705627 3,12 C3,7.02943725 7.02943725,3 12,3 C16.9705627,3 21,7.02943725 21,12 C21,16.9705627 16.9705627,21 12,21 Z M12,16 C12.5522847,16 13,15.5522847 13,15 C13,14.4477153 12.5522847,14 12,14 C11.4477153,14 11,14.4477153 11,15 C11,15.5522847 11.4477153,16 12,16 Z M12,9 C11.4477153,9 11,9.44771525 11,10 L11,12 C11,12.5522847 11.4477153,13 12,13 C12.5522847,13 13,12.5522847 13,12 L13,10 C13,9.44771525 12.5522847,9 12,9 Z" fill="#000000"/>
											</g>
										</svg>
									</span>
								</span>
							</div>
							<div class="d-flex flex-column flex-grow-1">
								<span class="font-weight-bold text-dark-75 font-size-lg mb-1">Action Required</span>
								<span class="text-muted font-weight-medium">This loan has been approved but no amortization schedule has been generated yet.</span>
							</div>
							<button wire:click="changeTabDisplay('amortizations')" class="btn btn-primary font-weight-bold py-2 px-6">Generate Schedule</button>
						</div>
					</div>
				</div>
			@endif
		</div>
	</div>
    <div class="d-flex flex-row row mb-7">
        <!--begin::Aside-->
        <div class="flex-row-auto offcanvas-mobile col-lg-4" id="kt_profile_aside">
            <!--begin::Profile Card-->
            <div class="card card-custom card-stretch">
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center">

                        @if ($loan->borrower->image)
                        <a href="{{ $loan->borrower->image }}" target="_blank" class="symbol symbol-60 symbol-lg-60 mr-5">
                            <img src="{{ $loan->borrower->image }}" alt="image" style="
                                max-height: 60px;
                                min-height: 60px;
                                max-width: 60px;
                                min-width: 60px;
                                object-fit: cover;">
                        </a>
                        @else
                        <div class="symbol symbol-primary symbol-60 mr-5 align-self-start align-self-xxl-center">
                            <span class="text-lg symbol-label font-weight-boldest">
                                {{ getNameInitials($loan->borrower->name) }}
                            </span>
                        </div>
                        @endif

                        <div class="line-height-sm">
                            <div class="d-flex flex-col">
                                <span class="font-weight-bolder text-xl text-dark-75">{{ $loan->borrower->name }}</span>
                                <span class="text-muted">{{ $loan->borrower->company }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                @if ($loan->loan_number)
                                <span wire:click="$emit('openModal', 'loans.loan-number-form', {{ json_encode(['loanId' => $loan->id]) }})" class="label label-md label-light-dark font-weight-bolder label-inline mt-2 mr-2 cursor-pointer">{{ $loan->loan_number }}</span>
                                @endif
                                @switch($loan->state)
                                @case(App\Enums\LoanState::PROCESSING)
                                <div class="label label-md label-light-warning label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::OPEN)
                                <div class="label label-md label-light-primary label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::FULLY_PAID)
                                <div class="label label-md label-light-success label-inline mt-2 mr-2 whitespace-no-wrap">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::DEFAULT)
                                <div class="label label-md label-light-info label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::NOT_TAKEN_UP)
                                <div class="label label-md label-light-secondary label-inline mt-2 mr-2 whitespace-no-wrap">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::APPROVED)
                                <div class="label label-md label-light-success label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::REJECTED)
                                <div class="label label-md label-light-danger label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break

                                @case(App\Enums\LoanState::CANCELLED)
                                <div class="label label-md label-light-danger label-inline mt-2 mr-2">
                                    {{ $loan->state }}
                                </div>
                                @break
                                @endswitch
                                @if ($loan->loan_number)
                                <a href="{{ route('collections.transactions', [$loan->borrower->customer->id, 'selectedLoan' => $loan->id, 'selectedFilter' => 'outstanding-balance']) }}" class="mt-2" title="View SOA of this loan." data-toggle="tooltip" target="_blank">
                                    <i class="flaticon-file-2"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!--end::User-->

                    <div class="border-top my-4"></div>
                    <!--begin::Nav-->
                    <div class="navi navi-bold navi-hover navi-active navi-link-rounded">
                        @if(!$loanApplication || $loanApplication->is_rejected)
                        <div class="navi-item mb-2">
                            <a wire:click="submitLoanApplication" class="navi-link py-4  @if ($loanTabDisplay == 'loan-application') active @endif bg-primary cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg text-white">Submit Loan Application</span>
                            </a>
                        </div>
                        @endif
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('statistics')" class="navi-link py-4  @if ($loanTabDisplay == 'statistics') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z" fill="#000000" />
                                                <rect fill="#000000" opacity="0.3" transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519) " x="16.3255682" y="2.94551858" width="3" height="18" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Statistics</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('amortizations')" class="navi-link py-4  @if ($loanTabDisplay == 'amortizations') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                                <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Amortizations</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('payment-history')" class="navi-link py-4  @if ($loanTabDisplay == 'payment-history') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                <rect fill="#000000" x="6" y="11" width="9" height="2" rx="1" />
                                                <rect fill="#000000" x="6" y="15" width="5" height="2" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Payment History</span>
                            </a>
                        </div>
                        @if($loan->loanApplication && $loan->state != App\Enums\LoanState::CANCELLED)
                        <div class="navi-item mb-2">
                            <a href="{{ route('borrowers.loanApplicationDetails', [$loan->id, $loan->loanApplication->id]) }}" class="navi-link py-4  @if ($loanTabDisplay == 'loan-application') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                                <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                                <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1" />
                                                <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1" />
                                                <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1" />
                                                <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1" />
                                                <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1" />
                                                <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Loan Application</span>
                            </a>
                        </div>
                        @endif
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('collaterals')" class="navi-link py-4  @if ($loanTabDisplay == 'collaterals') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <rect fill="#000000" opacity="0.3" x="2" y="5" width="20" height="14" rx="2" />
                                                <rect fill="#000000" x="2" y="8" width="20" height="3" />
                                                <rect fill="#000000" opacity="0.3" x="16" y="14" width="4" height="2" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Collaterals</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('guarantors')" class="navi-link py-4 @if ($loanTabDisplay == 'guarantors') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                <path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Guarantors</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('loan-files')" class="navi-link py-4 @if ($loanTabDisplay == 'loan-files') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                <rect fill="#000000" opacity="0.3" transform="translate(8.984240, 12.127098) rotate(-45.000000) translate(-8.984240, -12.127098) " x="7.41281179" y="10.5556689" width="3.14285714" height="3.14285714" rx="0.75" />
                                                <rect fill="#000000" opacity="0.3" transform="translate(15.269955, 12.127098) rotate(-45.000000) translate(-15.269955, -12.127098) " x="13.6985261" y="10.5556689" width="3.14285714" height="3.14285714" rx="0.75" />
                                                <rect fill="#000000" transform="translate(12.127098, 15.269955) rotate(-45.000000) translate(-12.127098, -15.269955) " x="10.5556689" y="13.6985261" width="3.14285714" height="3.14285714" rx="0.75" />
                                                <rect fill="#000000" transform="translate(12.127098, 8.984240) rotate(-45.000000) translate(-12.127098, -8.984240) " x="10.5556689" y="7.41281179" width="3.14285714" height="3.14285714" rx="0.75" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Loan Files</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('disclosure-statement')" class="navi-link py-4 @if ($loanTabDisplay == 'disclosure-statement') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                <path d="M14.5,12 C15.0522847,12 15.5,12.4477153 15.5,13 L15.5,16 C15.5,16.5522847 15.0522847,17 14.5,17 L9.5,17 C8.94771525,17 8.5,16.5522847 8.5,16 L8.5,13 C8.5,12.4477153 8.94771525,12 9.5,12 L9.5,11.5 C9.5,10.1192881 10.6192881,9 12,9 C13.3807119,9 14.5,10.1192881 14.5,11.5 L14.5,12 Z M12,10 C11.1715729,10 10.5,10.6715729 10.5,11.5 L10.5,12 L13.5,12 L13.5,11.5 C13.5,10.6715729 12.8284271,10 12,10 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Disclosure Statement and Acknowledgement</span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('promissory-note')" target="_blank" id="scrollButton" class="navi-link py-4 @if ($loanTabDisplay == 'promissory-note') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M13.6855025,18.7082217 C15.9113859,17.8189707 18.682885,17.2495635 22,17 C22,16.9325178 22,13.1012863 22,5.50630526 L21.9999762,5.50630526 C21.9999762,5.23017604 21.7761292,5.00632908 21.5,5.00632908 C21.4957817,5.00632908 21.4915635,5.00638247 21.4873465,5.00648922 C18.658231,5.07811173 15.8291155,5.74261533 13,7 C13,7.04449645 13,10.79246 13,18.2438906 L12.9999854,18.2438906 C12.9999854,18.520041 13.2238496,18.7439052 13.5,18.7439052 C13.5635398,18.7439052 13.6264972,18.7317946 13.6855025,18.7082217 Z" fill="#000000"/>
                                                <path d="M10.3144829,18.7082217 C8.08859955,17.8189707 5.31710038,17.2495635 1.99998542,17 C1.99998542,16.9325178 1.99998542,13.1012863 1.99998542,5.50630526 L2.00000925,5.50630526 C2.00000925,5.23017604 2.22385621,5.00632908 2.49998542,5.00632908 C2.50420375,5.00632908 2.5084219,5.00638247 2.51263888,5.00648922 C5.34175439,5.07811173 8.17086991,5.74261533 10.9999854,7 C10.9999854,7.04449645 10.9999854,10.79246 10.9999854,18.2438906 L11,18.2438906 C11,18.520041 10.7761358,18.7439052 10.4999854,18.7439052 C10.4364457,18.7439052 10.3734882,18.7317946 10.3144829,18.7082217 Z" fill="#000000" opacity="0.3"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Non-negotiable Promissory Note</span>
                            </a>
                        </div>

                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('printable-templates')" target="_blank" id="scrollButton" class="navi-link py-4 @if ($loanTabDisplay == 'printable-templates') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M16,17 L16,21 C16,21.5522847 15.5522847,22 15,22 L9,22 C8.44771525,22 8,21.5522847 8,21 L8,17 L5,17 C3.8954305,17 3,16.1045695 3,15 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,15 C21,16.1045695 20.1045695,17 19,17 L16,17 Z M17.5,11 C18.3284271,11 19,10.3284271 19,9.5 C19,8.67157288 18.3284271,8 17.5,8 C16.6715729,8 16,8.67157288 16,9.5 C16,10.3284271 16.6715729,11 17.5,11 Z M10,14 L10,20 L14,20 L14,14 L10,14 Z" fill="#000000" />
                                                <rect fill="#000000" opacity="0.3" x="8" y="2" width="8" height="2" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Printable Templates</span>
                            </a>
                        </div>

                        <div class="border-top my-4"></div>

                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('charges')" id="scrollButton" class="navi-link py-4 @if ($loanTabDisplay == 'charges') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10" />
                                                <rect fill="#000000" x="6" y="11" width="12" height="2" rx="1" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Charges</span>
                            </a>
                        </div>

                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('comments')" id="scrollButton" class="navi-link py-4 @if ($loanTabDisplay == 'comments') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M14.4862 18L12.7975 21.0566C12.5304 21.54 11.922 21.7153 11.4386 21.4483C11.2977 21.3704 11.1777 21.2597 11.0887 21.1255L9.01653 18H5C3.34315 18 2 16.6569 2 15V6C2 4.34315 3.34315 3 5 3H19C20.6569 3 22 4.34315 22 6V15C22 16.6569 20.6569 18 19 18H14.4862Z" fill="black" />
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6 7H15C15.5523 7 16 7.44772 16 8C16 8.55228 15.5523 9 15 9H6C5.44772 9 5 8.55228 5 8C5 7.44772 5.44772 7 6 7ZM6 11H11C11.5523 11 12 11.4477 12 12C12 12.5523 11.5523 13 11 13H6C5.44772 13 5 12.5523 5 12C5 11.4477 5.44772 11 6 11Z" fill="black" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Comments @if ($commentsCount > 0) ({{ number_format($commentsCount) }}) @endif</span>
                            </a>
                        </div>

                        <div class="navi-item mb-2">
                            <a wire:click="changeTabDisplay('settings')" class="navi-link py-4 @if ($loanTabDisplay == 'settings') active @endif cursor-pointer scrollButton">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Settings</span>
                            </a>
                        </div>
                    </div>
                    <!--end::Nav-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Profile Card-->
        </div>
        <!--end::Aside-->

        <div class="flex-row-fluid col-lg-8" id="rightTab">
            <div wire:loading class="w-100 card card-custom">
                <div class="card-body">
                    <div class="col-md-12 mt-6">
                        <div class="w-100 d-flex flex-col justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-lg mr-10" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl mt-7">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading.remove>
                @switch($loanTabDisplay)
                    @case('statistics')
                        @livewire('loans.loan-statistics', ['loanId' => $loan->id], key('loan-statistics-' . $loan->id))
                    @break

                    @case('amortizations')
                        @livewire('loans.amortizations.amortizations-index', ['loanId' => $loan->id])
                        @if ($loan->confirmed_amortization)
                            @livewire('loans.amortizations.manual-amortization-index', ['loanId' => $loan->id], key('manual-loan-amortizations'))
                        @endif
                    @break

                    @case('payment-history')
                        @livewire('loans.payment-history', ['loanId' => $loan->id], key('loan-payment-history-' . $loan->id))
                    @break

                    @case('collaterals')
                        @livewire('loan-collaterals.loan-collateral-index', ['loanId' => $loan->id], key('loan-collaterals-' . $loan->id))
                    @break

                    @case('guarantors')
                        @livewire('loan-guarantors.loan-guarantor-index', ['loanId' => $loan->id], key('loan-guarantors-' . $loan->id))
                    @break

                    @case('disclosure-statement')
                        @livewire('loan-disclosures.loan-disclosure-index', ['loanId' => $loan->id], key('loan-disclosures-' . $loan->id))
                    @break

                    @case('promissory-note')
                        @livewire('loan-promissory-note.index', ['loanId' => $loan->id], key('loan-promissory-note-' . $loan->id))
                    @break

                    @case('printable-templates')
                        @livewire('printable-templates.index', ['loanId' => $loan->id], key('loan-printable-templates-' . $loan->id))
                    @break

                    @case('loan-files')
                        @livewire('loans.loanfile', ['loanId' => $loan->id], key('loan-files-' . $loan->id))
                    @break

                    @case('charges')
                        @livewire('loan-penalties.loan-penalty-index', ['loanId' => $loan->id], key('loan-charges-' . $loan->id))
                    @break

                    @case('comments')
                        @livewire('comments.index', ['modelId' => $loan->id, 'modelType' => App\Models\Loan::class])
                    @break

                    @case('settings')
                        @livewire('loan-settings.loan-setting-form', ['loanId' => $loan->id, 'loanSettingId' => $loan->loanSetting ? $loan->loanSetting->id : null], key('loan-settings-' . $loan->id))
                    @break

                @endswitch
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Add smooth scrolling to all links
        $("#button").on('click', function(event) {

            // Make sure this.hash has a value before overriding default behavior
            if (this.hash !== "") {
                // Prevent default anchor click behavior
                event.preventDefault();

                // Store hash
                var hash = this.hash;

                // Using jQuery's animate() method to add smooth page scroll
                // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function() {

                    // Add hash (#) to URL when done scrolling (default click behavior)
                    window.location.hash = hash;
                });
            } // End if
        });
    });
    $(document).scroll(function() {
        var scroll_pos = $(window).scrollTop()
        if (scroll_pos > 10) {
            $('.scrollButton').click(function() {
                $("html, body").scrollTop(0).animate();
            });

        }
    });

    $(document).ready(function() {
        renderChart()

        window.addEventListener('render-chart', event => {
            renderChart();
        })

        function renderChart() {
            $.ajax({
                type: "POST"
                , url: "/loans/chart/loan-payment-progress-chart/{{ $loan->id }}"
                , data: {
                    _token: $('input[name="_token"]').val()
                }
            }).done(function(data) {
                paymentProgressChart(data);
            });

            function paymentProgressChart(value) {
                var options = {
                    chart: {
                        height: 280
                        , type: "radialBar"
                    , },

                    series: [value]
                    , colors: ["#20E647"]
                    , plotOptions: {
                        radialBar: {
                            hollow: {
                                margin: 0
                                , size: "80%"
                                , background: "#293450"
                            }
                            , track: {
                                dropShadow: {
                                    enabled: true
                                    , top: 2
                                    , left: 0
                                    , blur: 4
                                    , opacity: 0.15
                                }
                            }
                            , dataLabels: {
                                name: {
                                    offsetY: -10
                                    , color: "#fff"
                                    , fontSize: "13px"
                                }
                                , value: {
                                    color: "#fff"
                                    , fontSize: "30px"
                                    , show: true
                                }
                            }
                        }
                    }
                    , fill: {
                        type: "gradient"
                        , gradient: {
                            shade: "dark"
                            , type: "vertical"
                            , gradientToColors: ["#87D4F9"]
                            , stops: [0, 100]
                        }
                    }
                    , stroke: {
                        lineCap: "round"
                    }
                    , labels: ["Payment Progress"]
                };

                var chart = new ApexCharts(document.querySelector("#chart"), options);

                chart.render();
            }
        }
    });

</script>
