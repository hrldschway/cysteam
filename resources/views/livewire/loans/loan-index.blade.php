<div class="col-md-12" id="loan-index-container" wire:init="loadLoans">
    <!-- Include the create loan modal component without unnecessary keys -->
    <livewire:loans.create-loan-modal />
    
    <!-- Debug indicator -->
    <div id="loan-index-debug" style="display:none;">Modal event received: {{ $modalDebug ? 'Yes' : 'No' }}</div>
    
    <div class="row">
        <div class="col-lg-9 pl-0">
            <div class="card card-custom shadow-none gutter-b">
                <div class="card-body pt-0">
                    <div class="row mb-5">
                        <div class="w-100 col-md-12 d-flex align-items-center">
                            <div class="w-100" wire:ignore>
                                <div class="input-group d-flex flex-nowrap" style="width: 98% !important;">
                                    <select wire:model="selectedState" name="state" id="state"
                                        class="form-control searchable-select" style="width: 100% !important;">
                                        <option value="All">
                                            All
                                        </option>
                                        <option value="Processing">Processing</option>
                                        <option value="Open">Open</option>
                                        <option value="Fully Paid">Fully Paid</option>
                                        <option value="Default">Default</option>
                                        <option value="Not Taken Up">Not Taken Up</option>
                                        <option value="Approved">Approved</option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text" type="submit">
                                            Status
                                        </span>
                                    </div>
                                </div>
                            </div>
    
                            <div class="dropdown dropdown-inline">
                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a class="navi-link cursor-pointer" wire:click="createLoan">
                                                <span class="navi-icon mr-1"><i class="flaticon-add icon-md"></i></span>
                                                <span class="navi-text">Create Loan</span>
                                            </a>
                                        </li>
    
                                        <li class="navi-item">
                                            <a class="navi-link cursor-pointer"
                                                wire:click="$emit('openModal', 'loans.loan-form', {{ json_encode(['borrowerId' => $borrowerId]) }})"
                                                class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2 cursor-pointer">
                                                <span class="navi-icon mr-1"><i class="flaticon-add icon-md"></i></span>
                                                <span class="navi-text">Create Fully Paid Loan</span>
                                            </a>
                                        </li>
    
                                        <li class="navi-item">
                                            <a href="{{ route('loans.loansExport', [$borrowerId, 'selectedState' => $selectedState]) }}"
                                                target="_blank" class="navi-link cursor-pointer" title="Export">
                                                <span class="navi-icon mr-1"><i class="la la-file-export"></i></span>
                                                <span class="navi-text">Export File</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($loans->isNotEmpty())
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                                            <thead>
                                                <th class="whitespace-no-wrap">Loan No.</th>
                                                <th class="whitespace-no-wrap">Principal Amount</th>
                                                <th>Interest</th>
                                                <th>Vat</th>
                                                <th>Total</th>
                                                <th>Balance</th>
                                                <th>State</th>
                                                <th></th>
                                            </thead>
                                            <tbody>
                                                @foreach ($loans as $loan)
                                                    <tr>
                                                        <td>
                                                            @if ($loan->loan_number)
                                                                <span
                                                                    class="d-block font-weight-bold whitespace-no-wrap">
                                                                    {{ $loan->loan_number }}
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->amount ?? 0, 'PHP')
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_interest ?? 0, 'PHP')
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_vat ?? 0, 'PHP')
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_amount ?? 0, 'PHP')
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @if ($this->getTotalPrincipalPayment($loan->id) != 0)
                                                                    @money($loan->amortizationSchedules->sum('principal_amount') - $this->getTotalPrincipalPayment($loan->id), 'PHP')
                                                                @else
                                                                    @money($loan->amount - $loan->paid_principal_amount ?? 0, 'PHP')
                                                                @endif
                                                            </span>
                                                        </td>

                                                        <td>
                                                            @switch($loan->state)
                                                                @case(App\Enums\LoanState::PROCESSING)
                                                                    <div
                                                                        class="label label-lg label-light-warning label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::OPEN)
                                                                    <div
                                                                        class="label label-lg label-light-primary label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::FULLY_PAID)
                                                                    <div
                                                                        class="label label-lg label-light-success label-inline whitespace-no-wrap">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::DEFAULT)
                                                                    <div class="label label-lg label-light-info label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::NOT_TAKEN_UP)
                                                                    <div
                                                                        class="label label-lg label-light-secondary label-inline whitespace-no-wrap">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::APPROVED)
                                                                    <div
                                                                        class="label label-lg label-light-success label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::REJECTED)
                                                                    <div class="label label-lg label-light-danger label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break

                                                                @case(App\Enums\LoanState::CANCELLED)
                                                                    <div class="label label-lg label-light-danger label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                @break
                                                            @endswitch
                                                        </td>

                                                        <td class="text-right">
                                                            <div class="d-flex justify-content-end align-items-center">
                                                                <a href="{{ route('loans.show', [$loan->id, 'isFromDashboard' => false]) }}"
                                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                    <span class="svg-icon svg-icon-primary svg-icon-lg">
                                                                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg
                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                            xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                            width="24px" height="24px"
                                                                            viewBox="0 0 24 24" version="1.1">
                                                                            <g stroke="none" stroke-width="1"
                                                                                fill="none" fill-rule="evenodd">
                                                                                <rect x="0" y="0" width="24"
                                                                                    height="24" />
                                                                                <path
                                                                                    d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z"
                                                                                    fill="#000000" fill-rule="nonzero"
                                                                                    opacity="0.3" />
                                                                                <path
                                                                                    d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z"
                                                                                    fill="#000000" opacity="0.3" />
                                                                            </g>
                                                                        </svg>
                                                                        <!--end::Svg Icon-->
                                                                    </span>
                                                                </a>

                                                                @if ($loan->loanApplication()->exists())
                                                                    @if (
                                                                        $loan->loanApplication->state == App\Enums\BorrowerApplicationState::IN_PROGRESS ||
                                                                            $loan->loanApplication->state == App\Enums\BorrowerApplicationState::REJECTED)
                                                                        <a wire:click="editLoan({{ $loan->id }})"
                                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                            <span
                                                                                class="svg-icon svg-icon-primary svg-icon-sm">
                                                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg
                                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                    width="24px" height="24px"
                                                                                    viewBox="0 0 24 24"
                                                                                    version="1.1">
                                                                                    <g stroke="none" stroke-width="1"
                                                                                        fill="none"
                                                                                        fill-rule="evenodd">
                                                                                        <rect x="0" y="0"
                                                                                            width="24"
                                                                                            height="24" />
                                                                                        <path
                                                                                            d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z"
                                                                                            fill="#000000"
                                                                                            fill-rule="nonzero"
                                                                                            transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) " />
                                                                                        <path
                                                                                            d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z"
                                                                                            fill="#000000"
                                                                                            fill-rule="nonzero"
                                                                                            opacity="0.3" />
                                                                                    </g>
                                                                                </svg>
                                                                                <!--end::Svg Icon-->
                                                                            </span>
                                                                        </a>
                                                                    @endif
                                                                @endif

                                                                @if ($loan->state == App\Enums\LoanState::CANCELLED)
                                                                    <a wire:click="confirmDeleteLoan({{ $loan->id }})"
                                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                        <span
                                                                            class="svg-icon svg-icon-danger svg-icon-sm">
                                                                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg
                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="24px" height="24px"
                                                                                viewBox="0 0 24 24" version="1.1">
                                                                                <g stroke="none" stroke-width="1"
                                                                                    fill="none"
                                                                                    fill-rule="evenodd">
                                                                                    <rect x="0" y="0" width="24"
                                                                                        height="24" />
                                                                                    <path
                                                                                        d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                                                                        fill="#000000"
                                                                                        fill-rule="nonzero" />
                                                                                    <path
                                                                                        d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                                                                        fill="#000000"
                                                                                        opacity="0.3" />
                                                                                </g>
                                                                            </svg>
                                                                            <!--end::Svg Icon-->
                                                                        </span>
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        @if (method_exists($loans, 'links'))
                                            <div class="d-flex justify-content-center">
                                                {{ $loans->links() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x">
                                    <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path
                                                d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                fill="#000000" opacity="0.3" />
                                            <path
                                                d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                fill="#000000" />
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                </span>
                                <span class="text-lg text-dark mt-5">There are currently no loans.</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-3 d-flex flex-col pr-0">
            <div class="card card-custom shadow-none gutter-b">
                <div class="card-body p-0 d-flex flex-column">
                    @include('livewire.loans.widgets.payment-progress-chart')
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header border-0 pt-5">
                    <h5 class="card-title font-weight-bolder">
                        Due Dates
                    </h5>
                </div>
                <div class="card-body d-flex flex-column pt-0">
                    <div class="w-100 d-flex flex-col">
                        <span class="text-dark-50 font-weight-bolder text-lg mb-2">Today</span>
                        <div class="d-flex flex-col rounded">
                            @if ($todayDueDates->isNotEmpty())
                                @foreach ($todayDueDates as $todayDueDate)
                                    <div class="d-flex flex-col align-items-start line-height-md flex-grow-1 mb-2">
                                        @if ($todayDueDate->loan->loan_number)
                                            <span
                                                class="label label-md label-light-dark label-inline font-weight-bolder whitespace-no-wrap">
                                                {{ $todayDueDate->loan->loan_number }}
                                            </span>
                                        @endif
                                        <span class="font-weight-bolder text-dark-75 text-md">
                                            {{ date('F j, Y', strtotime($todayDueDate->due_date_at)) }}
                                        </span>
                                        <span class="text-dark-50 text-sm">
                                            {{ $todayDueDate->remarks }}
                                        </span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-dark-75 text-md">No due dates for this day.</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-top mb-3 mt-1"></div>

                    <div class="w-100 d-flex flex-col">
                        <span class="text-dark-50 font-weight-bolder text-lg mb-2">This Week</span>
                        <div class="d-flex flex-col rounded">
                            @if ($thisWeekDueDates->isNotEmpty())
                                @foreach ($thisWeekDueDates as $thisWeekDueDate)
                                    <div class="d-flex flex-col align-items-start line-height-md flex-grow-1 mb-2">
                                        @if ($thisWeekDueDate->loan->loan_number)
                                            <span
                                                class="label label-md label-light-dark label-inline font-weight-bolder whitespace-no-wrap">
                                                {{ $thisWeekDueDate->loan->loan_number }}
                                            </span>
                                        @endif
                                        <span class="font-weight-bolder text-dark-75 text-md">
                                            {{ date('F j, Y', strtotime($thisWeekDueDate->due_date_at)) }}
                                        </span>
                                        <span class="text-dark-50 text-sm">
                                            {{ $thisWeekDueDate->remarks }}
                                        </span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-dark-75 text-md">No due dates for this week.</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-top mb-3 mt-1"></div>

                    <div class="w-100 d-flex flex-col">
                        <span class="text-dark-50 font-weight-bolder text-lg mb-2">This Month</span>
                        <div class="d-flex flex-col rounded">
                            @if ($thisMonthDueDates->isNotEmpty())
                                @foreach ($thisMonthDueDates as $thisMonthDueDate)
                                    <div class="d-flex flex-col align-items-start line-height-md flex-grow-1 mb-2">
                                        @if ($thisMonthDueDate->loan->loan_number)
                                            <span
                                                class="label label-md label-light-dark label-inline font-weight-bolder whitespace-no-wrap">
                                                {{ $thisMonthDueDate->loan->loan_number }}
                                            </span>
                                        @endif
                                        <span class="font-weight-bolder text-dark-75 text-md">
                                            {{ date('F j, Y', strtotime($thisMonthDueDate->due_date_at)) }}
                                        </span>
                                        <span class="text-dark-50 text-sm">
                                            {{ $thisMonthDueDate->remarks }}
                                        </span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-dark-75 text-md">No due dates for this month.</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#state').on('change', function(e) {
            @this.set('selectedState', e.target.value);
        });
        
        // Simplified pause-updates handler
        window.addEventListener('pause-updates', event => {
            console.log('Updates paused');
        });
        
        // Simple direct handler - remove multiple attempts that cause loops
        window.addEventListener('trigger-loan-modal', event => {
            console.log('Opening loan modal for borrower:', event.detail.borrowerId);
            Livewire.emit('openCreateLoanModal', event.detail.borrowerId);
        });
    </script>
@endpush
