<div>
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <!--begin::Top-->
            <div class="w-100 d-flex">
                <!--begin::Pic-->
                <div class="flex-shrink-0 mr-7">
                    @if($supplier->file)
                        <div class="d-flex flex-col">
                            <a href="{{ $supplier->file->url }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                <img src="{{ $supplier->file->url }}" alt="image" style="
                                    max-height: 120px;
                                    min-height: 120px;
                                    max-width: 120px;
                                    min-width: 120px;
                                    object-fit: cover;">
                            </a>
                        </div>
                    @else
                        <div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($supplier->name) }}</span>
                        </div>
                    @endif
                </div>
                <!--end::Pic-->
                <!--begin: Info-->
                <div class="w-100 flex-grow-1">
                    <!--begin::Title-->
                    <div class="w-100 d-flex align-items-center justify-content-between flex-wrap mt-2">
                        <!--begin::User-->
                        <div class="w-100 mr-3">
                            <!--begin::Name-->
                            <div class="w-100 d-flex flex-col line-height-md">
                                <div class="w-100 d-flex justify-content-between align-items-center">
                                    <div class="d-flex flex-col line-height-md">
                                        <div class="d-flex align-items-center">
                                            <span class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                {{ $supplier->name }}
                                                @if($supplier->is_principal)
                                                    <i class="flaticon2-correct text-success icon-md ml-2"></i></span>
                                                @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ route('payables.transactions', $supplier->payable->id) }}"
                                            class="btn btn-sm btn-primary cursor-pointer" target="_blank">
                                            <i class="flaticon-file-2"></i>
                                            View Payable Transactions
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!--end::Name-->
                            <!--begin::Contacts-->
                            <div class="d-flex flex-wrap my-1">
                                @if($supplier->email)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                            <i class="flaticon2-new-email mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $supplier->email}}
                                    </div>
                                @endif
                                @if($supplier->contacts)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                            <i class="flaticon2-phone mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $supplier->contacts }}
                                    </div>
                                @endif
                                @if($supplier->address)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1" data-title="Address" data-toggle="tooltip">
                                            <i class="flaticon-placeholder-3 mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $supplier->address }}
                                    </div>
                                @endif
                            </div>
                            <!--end::Contacts-->
                        </div>
                        <!--begin::User-->
                    </div>
                    <!--end::Title-->
                    <div class="w-100 d-flex flex-col">
                        @if($supplier->terms)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Terms:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $supplier->terms }}</span>
                            </div>
                        @endif
                        @if($supplier->chartOfAccount)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Chart Of Account:</span>
                                <a href="/chart-of-accounts/overview?accountTypeTab={{ urldecode('Liabilities') }}&parentId={{ $supplier->chartOfAccount->id }}" target="_blank"
                                    class="font-weight-bold">
                                    {{ $supplier->chartOfAccount->name }}
                                </a>
                            </div>
                        @endif
                        @if($supplier->tin)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">TIN:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $supplier->tin }}</span>
                            </div>
                        @endif
                        <div class="w-100 d-flex align-items-center">
                            <span class="text-muted font-weight-bold mr-2" style="width: 20%">Withholding TAX:</span>
                            <span class="text-dark-50 font-weight-bold">@money($supplier->withholding_tax, 'PHP')</span>
                        </div>
                        @if($supplier->vat_type)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">VAT Type:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $supplier->vat_type }}</span>
                            </div>
                        @endif
                        <div class="w-100 d-flex align-items-center">
                            <span class="text-muted font-weight-bold mr-2" style="width: 20%">Vatable:</span>
                            @if ($supplier->is_vatable)
                                <i class="la la-check text-success"></i>
                            @else
                                <i class="la la-close text-danger"></i>
                            @endif
                        </div>
                        @if($supplier->mode_of_payment)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Mode Of Payment:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $supplier->mode_of_payment }}</span>
                            </div>
                        @endif
                        <div class="w-100 d-flex align-items-center">
                            <span class="text-muted font-weight-bold mr-2" style="width: 20%">Documents:</span>
                            <span class="font-weight-bold">
                                <a href="{{ route('medias.show', ['suppliers', $supplier->id]) }}" target="_blank">
                                    View Supporting Documents
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
                <!--end::Info-->
            </div>
            <!--end::Top-->
            <!--begin::Separator-->
            <div class="separator separator-solid my-7"></div>
            <!--end::Separator-->
            <!--begin::Bottom-->
            <div class="d-flex align-items-center flex-wrap">
                <!--begin: Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-graph icon-2x text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="text-dark-50 font-weight-bolder font-size-sm">Gross Sales</span>
                        <span class="text-dark-75 font-weight-bolder font-size-h5">
                            @money($grossSales ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                <!--end: Item-->
                <!--begin: Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-pie-chart icon-2x text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="text-dark-50 font-weight-bolder font-size-sm">Total Discounts</span>
                        <span class="text-dark-75 font-weight-bolder font-size-h5">
                            @money($totalDiscounts ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                <!--end: Item-->
                <!--begin: Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-dark-50 font-weight-bolder font-size-sm">Gross Profit</span>
                        <span class="text-dark-75 font-weight-bolder font-size-h5">
                            @money($grossSales - $totalDiscounts ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                <!--end: Item-->
            </div>
            <!--end::Bottom-->
        </div>
    </div>
</div>
@livewire('supplier.tabs', ['supplierId' => $supplier->id])
