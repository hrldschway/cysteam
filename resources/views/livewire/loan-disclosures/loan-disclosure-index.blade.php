<div class="w-100">
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title w-100 d-flex justify-content-between align-items-center">
                <h3 class="card-label">
                    Disclosure Statement & Acknowledgment
                </h3>
                
                <a href="{{ route('loans.createDisclosureReceipt', $loan->id) }}" class="btn btn-sm btn-primary" target="_blank">
                    <i class="icon-md la la-plus"></i> Add Disclosure Statement
                </a>
            </div>

        </div>

        <div class="card-body">
            <div class="w-100 d-flex flex-col">
                <h5 class="text-dark font-weight-bolder">Deductions</h5>
                @foreach ($loanDeductions as $loanDeduction)
                    <div class="d-flex align-items-center mb-3 rounded">
                        <!--begin::Title-->
                        <div class="d-flex flex-column flex-grow-1 mr-2">
                            <span
                                class="font-weight-bolder text-dark-75 text-md">@money($loanDeduction->amount ?? 0, 'PHP')</span>
                            <span
                                class="text-muted text-sm font-weight-bold">{{ $loanDeduction->loan_deduction_type }}</span>
                        </div>
                        <!--end::Title-->
                        <!--begin::Lable-->
                        <a wire:click="removeLoanDeduction({{ $loanDeduction->id }})"
                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                            <span class="svg-icon svg-icon-danger svg-icon-sm">
                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                    height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none"
                                        fill-rule="evenodd">
                                        <rect x="0" y="0" width="24"
                                            height="24" />
                                        <path
                                            d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                            fill="#000000" fill-rule="nonzero" />
                                        <path
                                            d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                            fill="#000000" opacity="0.3" />
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span>
                        </a>
                        <!--end::Lable-->
                    </div>
                @endforeach
            </div>

            <div class="border-top my-5"></div>

            <div class="w-100 d-flex flex-col">
                <div class="d-flex flex-col">
                    <span class="text-muted font-weight-bolder text-sm">Net Proceeds</span>
                    <span class="text-dark font-weight-bold text-lg">@money($loan->net_proceeds ?? 0, 'PHP')</span>
                </div>
                <div class="d-flex flex-col mt-3">
                    <span class="text-muted font-weight-bolder text-sm">Received By</span>
                    <span class="text-dark font-weight-bold text-lg">{{ $loan->disclosure_received_by }}</span>
                </div>
            </div>

            <div class="border-top my-5"></div>

            <div class="w-100 d-flex flex-col">
                <h5 class="text-dark font-weight-bolder">Loan Files</h5>
                @foreach ($loanFiles as $loanFile)
                    <div class="d-flex align-items-center mb-3 rounded">
                        <!--begin::Title-->
                        <div class="d-flex flex-column flex-grow-1 mr-2">
                            <a href="{{ $loanFile->url }}" target="_blank"
                                class="font-weight-bolder text-blue-500 text-md">
                                {{ $loanFile->name }}
                            </a>
                        </div>
                        <!--end::Title-->
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
