<div>
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <!--begin::Top-->
            <div class="w-100 d-flex">
                <!--begin::Pic-->
                <div class="flex-shrink-0 mr-7">
                    @if($customer->file)
                        <div class="d-flex flex-col">
                            <a href="{{ $customer->file->url }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                <img src="{{ $customer->file->url }}" alt="image" style="
                                    max-height: 120px;
                                    min-height: 120px;
                                    max-width: 120px;
                                    min-width: 120px;
                                    object-fit: cover;">
                            </a>
                        </div>
                    @else
                        <div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($customer->name) }}</span>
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
                                                {{ $customer->name }}
                                                @if($customer->is_key_account)
                                                    <i class="fas fa-key text-success icon-md ml-2"></i>
                                                @else
                                                    <i class="flaticon2-correct text-success icon-md ml-2"></i></span>
                                                @endif
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-50 text-sm font-weight-bold">{{ $customer->company }}</span>
                                            @if($customer->details)
                                                <span class="text-dark-25 mx-2">&#x25CF;</span>
                                                <span class="text-dark-50 text-sm font-weight-bold">{{ $customer->details }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ route('collections.transactions', $customer->id) }}" class="btn btn-sm btn-light-primary mr-2">
                                            <i class="flaticon-file-2"></i>
                                            View SOA
                                        </a>
                                        @if($customer->borrower)
                                            <a href="{{ route('borrowers.show', $customer->borrower->id) }}" class="btn btn-sm btn-light-primary mr-2">
                                                View Borrower Details
                                            </a>
                                        @endif
                                        <a wire:click="$emit('openModal', 'customer.form', {{ json_encode(['customerId' => $customer->id]) }})" 
                                            class="btn btn-sm btn-primary cursor-pointer">
                                            <i class="flaticon-edit"></i>
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!--end::Name-->
                            <!--begin::Contacts-->
                            <div class="d-flex flex-wrap my-1">
                                @if($customer->email)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                            <i class="flaticon2-new-email mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $customer->email }}
                                    </div>
                                @endif
                                @if($customer->contact_number)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                            <i class="flaticon2-phone mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $customer->contact_number }}
                                    </div>
                                @endif
                                @if($customer->customerCategory)
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1" data-title="Customer Category" data-toggle="tooltip">
                                            <i class="flaticon2-menu-2 mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $customer->customerCategory->category }}
                                    </div>
                                @endif
                                {{-- @if($customer->customerGroup) --}}
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1" data-title="Customer Group" data-toggle="tooltip">
                                            <i class="flaticon2-group mr-2 font-size-lg"></i>
                                        </span>
                                        @if($customer->customerGroup)
                                            <div class="d-flex align-items-center">
                                                <span class="mr-2">{{ $customer->customerGroup->name }}</span>
                                                <i wire:click="$emit('openModal', 'customer.customer-group.form', {{ json_encode(['customerId' => $customer->id]) }})" 
                                                    class="flaticon-edit text-primary icon-nm mr-2 cursor-pointer" 
                                                        data-title="Update Customer Group" data-toggle="tooltip"></i>
                                                <i wire:click="detachGroup({{ $customer->id }})" 
                                                    class="la la-close text-danger icon-nm cursor-pointer" 
                                                        data-title="Remove Customer Group" data-toggle="tooltip"></i>
                                            </div>
                                        @else
                                        <span wire:click="$emit('openModal', 'customer.customer-group.form', {{ json_encode(['customerId' => $customer->id]) }})"
                                            class="label label-primary label-inline font-weight-normal cursor-pointer">Attach Customer Group</span>
                                        @endif
                                        {{-- {{ $customer->customerGroup->name }} --}}
                                    </div>
                                {{-- @endif --}}
                                @if($customer->address != '')
                                    <div class="d-flex flex-nowrap text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1" data-title="Address" data-toggle="tooltip">
                                            <i class="flaticon-placeholder-3 mr-2 font-size-lg"></i>
                                        </span>
                                        {{ $customer->address }}
                                    </div>
                                @endif
                            </div>
                            <!--end::Contacts-->
                        </div>
                        <!--begin::User-->
                    </div>
                    <!--end::Title-->
                    <div class="w-100 d-flex flex-col">
                        @if($customer->tin)
                            <div class="w-100 d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">TIN:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $customer->tin }}</span>
                            </div>
                        @endif
                        @if(!config('modules.lending'))
                            <div class="d-flex align items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Mode Of Payment:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $customer->mode_of_payment }}</span>
                            </div>
                            @if($customer->payment_terms)
                                <div class="d-flex align-items-center">
                                    <span class="text-muted font-weight-bold mr-2" style="width: 20%">Payment Terms:</span>
                                    <span class="text-dark-50 font-weight-bold">{{ $customer->payment_terms }}</span>
                                </div>
                            @endif
                        @endif
                        @if($customer->credit_limit > 0)
                            <div class="d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Credit Limit:</span>
                                <span class="text-dark-50 font-weight-bold">@money($customer->credit_limit, 'PHP')</span>
                            </div>
                        @endif
                        <div class="d-flex align-items-center">
                            <span class="text-muted font-weight-bold mr-2" style="width: 20%">Documents:</span>
                            <a href="{{ route('medias.show', ['customers', $customer->id]) }}" class="btn-link"> View Supporting Documents </a>
                        </div>
                        @if(!config('modules.lending'))
                            <div class="d-flex align-items-center flex-nowrap">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Pricing:</span>
                                <div class="d-flex align-items-center">
                                    @if($customer->pricing)
                                        <a href="{{ route('pricings.show', $customer->pricing->id) }}" class="mr-5">
                                            {{ $customer->pricing->name }}
                                        </a>
                                    @else
                                        <span wire:click="$emit('openModal', 'customer.pricing.form', {{ json_encode(['customerId' => $customer->id]) }})" 
                                            class="label label-secondary label-inline font-weight-lighter cursor-pointer mr-2">
                                            <i class="la la-plus icon-nm text-primary mr-1"></i>
                                            Attach Pricing
                                        </span>
                                    @endif
                                    @if($customer->pricing_id)
                                        <span wire:click="$emit('openModal', 'customer.pricing.form', {{ json_encode(['customerId' => $customer->id]) }})" 
                                            class="label label-secondary label-inline font-weight-lighter cursor-pointer mr-2">
                                            <i class="la la-edit icon-nm text-success mr-1"></i>
                                            Update Pricing
                                        </span>
                                        <span wire:click="detach({{ $customer->id }})" 
                                            class="label label-secondary label-inline font-weight-lighter cursor-pointer mr-2">
                                            <i class="flaticon-delete icon-sm text-danger mr-1"></i>
                                            Detach Pricing
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if($customer->latitude)
                            <div class="d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Latitude:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $customer->latitude }}</span>
                            </div>
                        @endif
                        @if($customer->longitude)
                            <div class="d-flex align-items-center">
                                <span class="text-muted font-weight-bold mr-2" style="width: 20%">Longitude:</span>
                                <span class="text-dark-50 font-weight-bold">{{ $customer->longitude }}</span>
                            </div>
                        @endif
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
                        <i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Total Purchase Amount</span>
                        <span class="font-weight-bolder font-size-h5">@money($totalPurchaseAmount ?? 0, 'PHP')</span>
                    </div>
                </div>
                <!--end: Item-->
                <!--begin: Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="fas fa-wallet icon-xl"></i>
                    </span>
                    <div class="d-flex flex-column text-dark-75">
                        <span class="font-weight-bolder font-size-sm">Wallet</span>
                        <span class="font-weight-bolder font-size-h5">@money($customer->wallet->balance ?? 0, 'PHP')</span>
                    </div>
                </div>
                <!--end: Item-->
                <!--begin: Item-->
                @if(config('modules.lending') && $customer->borrower && $customer->borrower->loans)
                    <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                        <span class="mr-4">
                            <i class="flaticon-pie-chart icon-2x text-muted font-weight-bold"></i>
                        </span>
                        <div class="d-flex flex-column text-dark-75">
                            <span class="font-weight-bolder font-size-sm">Total Loan Amount</span>
                            <span class="font-weight-bolder font-size-h5">
                                @money($customer->borrower->loans->sum('total_amount') ?? 0, 'PHP')
                            </span>
                        </div>
                    </div>
                @endif
                <!--end: Item-->
                <!--begin: Item-->
                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                    <span class="mr-4">
                        <i class="flaticon-chat-1 icon-2x text-muted font-weight-bold"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-dark-75 font-weight-bolder font-size-sm">{{ number_format($commentCount) }} {{ $commentCount > 1 ? 'Comments' : 'Comment' }}</span>
                        <a href="{{ route('customers.comments', $customer->id) }}" class="text-primary font-weight-bolder">View</a>
                    </div>
                </div>
                <!--end: Item-->
            </div>
            <!--end::Bottom-->
        </div>
    </div>
</div>
@livewire('customer.customer-tabs', ['customerId' => $customer->id])
