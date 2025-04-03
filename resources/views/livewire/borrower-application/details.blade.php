<div>
    <div class="card card-custom gutter-b col-md-6">
        <div class="card-body px-6 py-8">
            <div class="w-100 d-flex flex-col pb-8" style="border-bottom: 1px solid #eee">
                <div class="d-flex">
                    <div class="mr-5">
                        @if($borrower->image)
                            <div class="d-flex flex-col">
                                <a href="{{ $borrower->image }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                    <img src="{{ $borrower->image }}" alt="image" style="
                                        max-height: 60px;
                                        min-height: 60px;
                                        max-width: 60px;
                                        min-width: 60px;
                                        object-fit: cover;">
                                </a>
                            </div>
                        @else
                            <div class="symbol symbol-50 symbol-lg-60 symbol-light-primary">
                                <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($borrower->name) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex flex-col justify-content-between">
                        <div class="d-flex flex-col line-height-md">
                            <a href="{{ route('borrowers.show', $borrower->id) }}" target="_blank" 
                                class="font-weight-bold">
                                {{ $borrower->name }}
                            </a>
                            <span class="text-dark-50 text-sm font-weight-bold">{{ $borrower->company }}</span>
                            @if ($loan->loan_number)
                                <div>
                                    <span wire:click="$emit('openModal', 'loans.loan-number-form', {{ json_encode(['loanId' => $loan->id]) }})"
                                        class="label label-md label-light-dark font-weight-bolder label-inline mt-2 mr-2 cursor-pointer">{{ $loan->loan_number }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        <tr>
                            <th style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    REQUESTED AMOUNT
                                </span>
                            </th>
                            <td class="text-right">
                                @if ($borrowerApplication->requested_amount)
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="bg-light-primary rounded p-2 mr-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            ₱
                                        </div>
                                        <span class="text-dark-75 line-height-sm font-weight-bolder font-size-lg">
                                            {{ number_format($borrowerApplication->requested_amount ?? 0, 2) }}
                                        </span>
                                    </div>
                                @else
                                    <button
                                        wire:click="openRequestedAmount({{ $borrowerApplication->id }})"
                                        class="btn btn-sm btn-primary shadow-sm" style="border-radius: 6px;">
                                        <i class="la la-plus-circle mr-1"></i> Enter Amount
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    INCOME RATIO
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                @php
                                    $ratioAssessment = $borrowerApplication->getIncomeToPaymentRatioAssessment();
                                @endphp
                                
                                @if($ratioAssessment['description'] !== 'N/A')
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="d-flex align-items-center justify-content-end px-3 py-2 rounded shadow-sm" 
                                                style="background-color: rgba({{ $ratioAssessment['class'] == 'success' ? '27, 197, 189, 0.1' : 
                                                                            ($ratioAssessment['class'] == 'warning' ? '255, 168, 0, 0.1' : 
                                                                            ($ratioAssessment['class'] == 'danger' ? '246, 78, 96, 0.1' : '0, 0, 0, 0.1')) }}); min-width: 100px;"
                                                data-toggle="tooltip" 
                                                data-placement="top" 
                                                title="{{ $ratioAssessment['tooltip'] }}">
                                            @if($ratioAssessment['icon'])
                                                <i class="la {{ $ratioAssessment['icon'] }} mr-2 text-{{ $ratioAssessment['class'] }}"></i>
                                            @endif
                                            <span class="font-weight-bold text-{{ $ratioAssessment['class'] }}">
                                                {{ $ratioAssessment['description'] }}
                                            </span>
                                        </div>
                                        <button class="btn btn-sm btn-icon ml-2 shadow-sm" style="border-radius: 6px;" 
                                            wire:click="$emit('openModal', 'borrower-application.income-ratio-details', {{ json_encode(['borrowerApplicationId' => $borrowerApplication->id]) }})">
                                            <i class="la la-info-circle text-info"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted font-italic">{{ $ratioAssessment['description'] }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    RQMT SUBMITTED
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                <span class="text-dark-75 line-height-sm d-block">
                                    @if ($borrowerApplication->is_requirement_submitted)
                                        <span class="text-xl">&#x2705;</span>
                                    @else
                                        @if ($borrowerApplication->requested_amount)
                                            <span
                                                wire:click="openRequirementSubmitted({{ $borrowerApplication->id }})"
                                                class="text-2xl cursor-pointer">
                                                &#x274F;
                                            </span>
                                        @endif
                                    @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    RQMT REVIEWED
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                <span class="text-dark-75 line-height-sm d-block">
                                    @if ($borrowerApplication->is_requirement_reviewed)
                                        <span class="text-xl">&#x2705;</span>
                                    @else
                                        @if ($borrowerApplication->is_requirement_submitted)
                                            <span
                                                wire:click="openRequirementReviewed({{ $borrowerApplication->id }})"
                                                class="text-2xl cursor-pointer">
                                                &#x274F;
                                            </span>
                                        @endif
                                    @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    RECOMMENDED
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                @if ($borrowerApplication->is_recommended)
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-center">
                                                <span class="text-success mr-1">₱</span>
                                                <span class="font-weight-bolder text-dark-75">
                                                    {{ number_format($borrowerApplication->recommended_amount ?? 0, 2) }}
                                                </span>
                                            </div>
                                            <span class="badge badge-light-success font-size-xs mt-1">Recommended</span>
                                        </div>
                                        <button
                                            wire:click="$emit('openModal', 'borrower-application.recommendation', {{ json_encode(['borrowerApplicationId' => $borrowerApplication->id, 'viewMode' => true]) }})"
                                            class="btn btn-sm btn-icon btn-light-primary ml-2 shadow-sm" style="border-radius: 6px;">
                                            <i class="la la-comment-dots"></i>
                                        </button>
                                    </div>
                                @else
                                    @if ($borrowerApplication->is_requirement_reviewed)
                                        <button
                                            wire:click="$emit('openModal', 'borrower-application.recommendation', {{ json_encode(['borrowerApplicationId' => $borrowerApplication->id]) }})"
                                            class="btn btn-sm btn-light-primary font-weight-bold shadow-sm" style="border-radius: 6px;">
                                            <i class="la la-thumbs-up mr-1"></i> Add
                                        </button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    STATE
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                @switch($borrowerApplication->state)
                                    @case(App\Enums\BorrowerApplicationState::IN_PROGRESS)
                                        <div class="d-flex align-items-center justify-content-end">
                                            <div class="bg-warning rounded-circle mr-2" style="width: 8px; height: 8px;"></div>
                                            <span class="font-weight-bold text-warning">
                                                In Progress
                                            </span>
                                        </div>
                                    @break

                                    @case(App\Enums\BorrowerApplicationState::FOR_APPROVAL)
                                        <button
                                            wire:click.prefetch="openState({{ $borrowerApplication->id }})"
                                            class="btn btn-sm btn-light-primary font-weight-bold shadow-sm" style="border-radius: 6px;">
                                            <i class="la la-clipboard-list mr-1"></i> For Approval
                                        </button>
                                    @break

                                    @case(App\Enums\BorrowerApplicationState::APPROVED)
                                        <div class="d-flex align-items-center justify-content-end">
                                            <div class="bg-success rounded-circle mr-2" style="width: 8px; height: 8px;"></div>
                                            <span class="font-weight-bold text-success">
                                                Approved
                                            </span>
                                        </div>
                                    @break

                                    @case(App\Enums\BorrowerApplicationState::REJECTED)
                                        <div class="d-flex align-items-center justify-content-end">
                                            <div class="bg-danger rounded-circle mr-2" style="width: 8px; height: 8px;"></div>
                                            <span class="font-weight-bold text-danger">
                                                Rejected
                                            </span>
                                        </div>
                                    @break
                                @endswitch
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    APPROVED AMOUNT
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                <div class="d-flex justify-content-end">
                                    @if ($borrowerApplication->approved_amount)
                                        <div class="d-flex align-items-center flex-nowrap">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light-success rounded-circle p-1 mr-2" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="la la-check text-success"></i>
                                                </div>
                                                <span class="font-weight-bolder text-dark-75">
                                                    <span class="text-success">₱</span> {{ number_format($borrowerApplication->approved_amount ?? 0, 2) }}
                                                </span>
                                            </div>
                                            @if (!$borrowerApplication->released_date)
                                                <button
                                                    wire:click="openApprovedAmount({{ $borrowerApplication->id }})"
                                                    class="btn btn-xs btn-icon btn-light-primary shadow-sm ml-2" style="border-radius: 6px;">
                                                    <i class="la la-pencil-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        @if ($borrowerApplication->is_approved)
                                            <button
                                                wire:click.prefetch="openApprovedAmount({{ $borrowerApplication->id }})"
                                                class="btn btn-sm btn-light-primary font-weight-bold shadow-sm" style="border-radius: 6px;">
                                                <i class="la la-plus-circle mr-1"></i> Enter Amount
                                            </button>
                                        @else
                                            <span class="text-muted font-italic">Not yet approved</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    RELEASED DATE
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                @if ($borrowerApplication->approved_amount)
                                    @if ($borrowerApplication->released_date)
                                        <span class="mr-2">
                                            {{ $borrowerApplication->released_date ? date('F j, Y', strtotime($borrowerApplication->released_date)) : $borrowerApplication->released_date }}
                                        </span>
                                        <button
                                            wire:click="openReleaseDate({{ $borrowerApplication->id }})"
                                            class="btn btn-sm btn-icon shadow-sm" style="border-radius: 6px;">
                                            <i class="la la-calendar h-5 w-5"></i>
                                        </button>
                                    @else
                                        <button
                                            wire:click="openReleaseDate({{ $borrowerApplication->id }})"
                                            class="btn btn-sm btn-icon shadow-sm" style="border-radius: 6px;">
                                            <i class="la la-calendar h-5 w-5"></i>
                                        </button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span style="color: #B5B5C3; font-size: 0.9rem; letter-spacing: 0.1rem; font-weight: 500;">
                                    RECEIVED DATE
                                </span>
                            </td>
                            <td class="text-right whitespace-no-wrap">
                                <div class="d-flex justify-content-end">
                                    @if ($borrowerApplication->released_date)
                                        @if ($borrowerApplication->received_date)
                                            <span class="mr-2">
                                                {{ $borrowerApplication->received_date ? date('F j, Y', strtotime($borrowerApplication->received_date)) : $borrowerApplication->received_date }}
                                            </span>
                                            <button
                                                wire:click="openReceiveDate({{ $borrowerApplication->id }})"
                                                class="btn btn-sm btn-icon shadow-sm" style="border-radius: 6px;">
                                                <i class="la la-calendar h-5 w-5"></i>
                                            </button>
                                        @else
                                            <button
                                                wire:click="openReceiveDate({{ $borrowerApplication->id }})"
                                                class="btn btn-sm btn-icon shadow-sm" style="border-radius: 6px;">
                                                <i class="la la-calendar h-5 w-5"></i>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderStateSelect()
        renderRequirementSubmittedSelect()
        renderRequirementReviewedSelect()
        renderRecommendedSelect()

        window.addEventListener('render-filter-inputs', event => {
            renderStateSelect()
            renderRequirementSubmittedSelect()
            renderRequirementReviewedSelect()
            renderRecommendedSelect()

            $(function() {
                var start = moment("{{ request()->start ?? now() }}");
                var end = moment("{{ request()->end ?? now() }}");
                var startDate = "";
                var endDate = "";

                function cb(start, end, label) {
                    var title = '';
                    var range = '';

                    if ((end - start) < 100 || label == 'Today') {
                        title = 'Today:';
                        range = start.format('MMM D');
                    } else {
                        range = start.format('MMM D') + ' - ' + end.format('MMM D');
                    }

                    $('#kt_dashboard_daterangepicker_date').html(range);
                    $('#kt_dashboard_daterangepicker_title').html(title);
                }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                startDate: start,
                endDate: end,
                opens: 'left',
                buttonClasses: ['btn btn-default'],
                applyClass: 'btn-small btn-primary',
                cancelClass: 'btn-small',
                format: 'YYYY-MM-DD',
                separator: ' to ',
                locale: {
                    applyLabel: 'Submit',
                    fromLabel: 'From',
                    toLabel: 'To',
                    customRangeLabel: 'Custom Range',
                    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                        'September', 'October', 'November', 'December'
                    ],
                    firstDay: 1
                }
                }, function(start, end, label) {
                    startDate = start;
                    endDate = end;
                    @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                    @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                    cb(start, end, '');
                });

                $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                    @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                    @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                    if (!startDate) {
                        @this.set('endDateRange', start.format('YYYY-MM-DD'));
                    }
                });
            });

        });

        
        window.addEventListener('release-date-input-field', function(event) {
            Swal.fire({
                title: 'Release Date',
                icon: 'question',
                type: 'question',
                html: '<input id="release-datepicker" placeholder="Enter release date." readonly class="swal2-input">',
                customClass: 'swal2-overflow',
                confirmButtonText: 'Save',
                cancelButtonText: 'Cancel',
                showCancelButton: true,
                showCloseButton: true,
                reverseButtons: true,
                onOpen: function() {
                    const arrows = {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>'
                    }
                    $('#release-datepicker').datepicker({
                        autoclose: true,
                        clearBtn: true,
                        endDate: event.detail.borrowerApplication?.received_date,
                        orientation: "top left",
                        templates: arrows,
                        format: {
                            toDisplay: function(date, format, language) {
                                const d = new Date(date);
                                return d.toLocaleString('en-US', {
                                    month: 'long',
                                    day: 'numeric',
                                    year: 'numeric'
                                });
                            },
                            toValue: function(date, format, language) {
                                const d = new Date(date);
                                return new Date(d);
                            }
                        }
                    });
                    if (event.detail.borrowerApplication?.released_date) {
                        $('#release-datepicker').datepicker('setUTCDate',
                            new Date(event.detail.borrowerApplication.released_date));
                    }
                }
            }).then(function(result) {
                if (result.value) {
                    @this.saveBorrowerApplicationReleaseDate(
                        event.detail.borrowerApplication.id,
                        $('#release-datepicker').val()
                    );
                }
            });
        });

        window.addEventListener('receive-date-input-field', function(event) {
            Swal.fire({
                title: 'Received Date',
                icon: 'question',
                type: 'question',
                html: '<input id="receive-datepicker" placeholder="Enter received date." readonly class="swal2-input">',
                customClass: 'swal2-overflow',
                confirmButtonText: 'Save',
                cancelButtonText: 'Cancel',
                showCancelButton: true,
                showCloseButton: true,
                reverseButtons: true,
                onOpen: function() {
                    const arrows = {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>'
                    }
                    $('#receive-datepicker').datepicker({
                        autoclose: true,
                        clearBtn: true,
                        todayHighlight: event.detail.borrowerApplication?.received_date ?
                            false : true,
                        orientation: "top left",
                        startDate: event.detail.borrowerApplication?.released_date,
                        templates: arrows,
                        format: {
                            toDisplay: function(date, format, language) {
                                const d = new Date(date);
                                return d.toLocaleString('en-US', {
                                    month: 'long',
                                    day: 'numeric',
                                    year: 'numeric'
                                });
                            },
                            toValue: function(date, format, language) {
                                const d = new Date(date);
                                return new Date(d);
                            }
                        }
                    });
                    if (event.detail.borrowerApplication?.received_date) {
                        $('#receive-datepicker').datepicker('setUTCDate',
                            new Date(event.detail.borrowerApplication.received_date));
                    }
                }
            }).then(function(result) {
                if (result.value) {
                    @this.saveBorrowerApplicationReceiveDate(
                        event.detail.borrowerApplication.id,
                        $('#receive-datepicker').val()
                    );
                }
            });
        });

        function renderStateSelect() {
            $('#state').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#state').on('change', function(e) {
                @this.set('filterByState', e.target.value);
            });
        }

        function renderRequirementSubmittedSelect() {
            $('#isRequirementSubmitted').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#isRequirementSubmitted').on('change', function(e) {
                @this.set('filterByRequirementSubmitted', e.target.value);
            });
        }

        function renderRequirementReviewedSelect() {
            $('#isRequirementReviewed').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#isRequirementReviewed').on('change', function(e) {
                @this.set('filterByRequirementReviewed', e.target.value);
            });
        }

        function renderRecommendedSelect() {
            $('#isRecommended').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#isRecommended').on('change', function(e) {
                @this.set('filterByRecommended', e.target.value);
            });
        }
    })  
    </script>
@endpush