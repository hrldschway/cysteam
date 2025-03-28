<div class="financial-dashboard">
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible fade show shadow-sm border-left border-success border-w-3">
            <div class="d-flex align-items-center">
                <span class="alert-icon bg-success text-white rounded-circle p-2 mr-3">
                    <i class="la la-check"></i>
                </span>
                <span class="text-md font-weight-bold">
                    {{ session('message') }}
                </span>
                <button type="button" class="close ml-auto" data-dismiss="alert"><span>&times;</span></button>
            </div>
        </div>
    @endif

    <div class="card-toolbar text-right m-2 d-flex flex-col justify-content-start">
        <div class="card-toolbar">
            <div class="dropdown dropdown-inline mb-2">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle shadow-sm border" 
                   style="border-radius: 6px;"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="la la-cog text-primary mr-1"></i> Quick Actions
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right shadow-lg" style="width: 350px; border-radius: 8px; border: none;">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Select Action:
                            </span>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('borrowers.exportBorrowerApplications') }}" class="navi-link">
                                <span class="navi-icon bg-light-primary rounded-circle p-2">
                                    <i class="la la-download text-primary"></i>
                                </span>
                                <span class="navi-text">
                                    Export
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card card-custom mb-10 shadow-sm" style="border-radius: 8px; border: none; overflow: hidden;">
            <div class="card-header flex-wrap d-flex justify-content-between align-items-center bg-white" style="border-bottom: 1px solid #f3f6f9;">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder text-dark">
                        <i class="la la-money-bill-wave text-primary mr-2"></i>Borrower Applications
                    </h3>
                </div>
                <div class="card-toolbar">
                    <button wire:click="toggleFilters()" class="btn btn-icon btn-light-primary hover-scale-110 shadow-sm" style="border-radius: 6px;">
                        @if ($filterToggle)
                            <span data-toggle="tooltip" title="Hide Filters">
                                <i class="la la-filter text-primary la-lg"></i>
                            </span>
                        @else
                            <span data-toggle="tooltip" title="Show Filters">
                                <i class="la la-filter text-muted la-lg"></i>
                            </span>
                        @endif
                    </button>
                </div>
            </div>

            <div class="card-body pt-0">
                @if($filterToggle)
                    <div class="filter-panel bg-light-secondary p-4 mb-5 mt-4 rounded shadow-sm" style="border: 1px solid #f3f6f9;">
                        <div class="row justify-content-end mt-5">
                            <div class="w-100 d-flex justify-content-between align-items-center">
                                <div class="col-md-4 d-flex">
                                    <div class="form-group w-100">
                                        <div class="input-group">
                                            <input wire:model="search" type="search" class="form-control shadow-sm"
                                                placeholder="Search for..." style="border-radius: 6px 0 0 6px;"/>

                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;">
                                                    Search <i class="la la-search"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex justify-content-center">
                                    <div class="w-100" wire:ignore>
                                        <div class="form-group w-100">
                                            <div class="input-group w-100 d-flex flex-nowrap">
                                                <select wire:model="filterByState" name="status" id="state"
                                                    class="form-control searchable-select">
                                                    <option value="All">All</option>
                                                    @foreach ($borrowerApplicationStates as $borrowerApplicationState)
                                                        <option value="{{ $borrowerApplicationState }}">
                                                            {{ $borrowerApplicationState }}</option>
                                                    @endforeach
                                                </select>

                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;" type="submit">
                                                        Filter By State <i class="la la-filter"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex justify-content-end">
                                    <div class="w-100" wire:ignore>
                                        <div class="form-group">
                                            <a class="input-group d-flex align-items-center p-0 btn btn-sm font-weight-bold"
                                                id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                                                title="Select released date daterange" data-placement="left">
                                                <div class="form-control d-flex flex-nowrap shadow-sm" style="border-radius: 6px;">
                                                    <span class="text-muted font-size-base font-weight-bold mr-2"
                                                        id="kt_dashboard_daterangepicker_title">Custom Date</span>
                                                    <span class="text-primary font-size-base font-weight-bolder mr-2"
                                                        id="kt_dashboard_daterangepicker_date">
                                                        @if (request()->start)
                                                            {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                                        @endif

                                                        @if (request()->end)
                                                            {{ date('M j', strtotime(request()->end)) }}
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;" type="submit">
                                                        Release Date <i class="la la-calendar"></i>
                                                    </span>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-100 d-flex justify-content-between align-items-center">
                                <div class="col-md-4 d-flex">
                                    <div class="w-100" wire:ignore>
                                        <div class="input-group w-100 d-flex flex-nowrap">
                                            <select wire:model="filterByRequirementSubmitted" name="isRequirementSubmitted"
                                                id="isRequirementSubmitted" class="form-control searchable-select">
                                                <option value="All">All</option>
                                                <option value="isSubmitted">Submitted</option>
                                                <option value="notSubmitted">Not Submitted</option>
                                            </select>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;" type="submit">
                                                    RQMT Submitted <i class="la la-filter"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex justify-content-center">
                                    <div class="w-100" wire:ignore>
                                        <div class="input-group w-100 d-flex flex-nowrap">
                                            <select wire:model="filterByRequirementReviewed" name="isRequirementReviewed"
                                                id="isRequirementReviewed" class="form-control searchable-select">
                                                <option value="All">All</option>
                                                <option value="isReviewed">Reviewed</option>
                                                <option value="notReviewed">Not Reviewed</option>
                                            </select>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;" type="submit">RQMT Reviewed
                                                    <i class="la la-filter"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex justify-content-end">
                                    <div class="w-100" wire:ignore>
                                        <div class="input-group w-100 d-flex flex-nowrap">
                                            <select wire:model="filterByRecommended" name="isRecommended" id="isRecommended"
                                                class="form-control searchable-select">
                                                <option value="All">All</option>
                                                <option value="isRecommended">Recommended</option>
                                                <option value="notRecommended">Not Recommended</option>
                                            </select>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white shadow-sm" style="border-radius: 0 6px 6px 0;" type="submit">Recommended
                                                    <i class="la la-filter"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 overflow-x-auto">
                            @if ($borrowerApplications->isNotEmpty())
                                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline shadow-sm"
                                       style="border-radius: 8px; overflow: hidden;">
                                    <thead style="background-color: #f8f9fa;">
                                        <tr>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-user text-primary mr-1"></i> Borrower
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-dollar-sign text-primary mr-1"></i> Requested Amount
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-chart-pie text-primary mr-1"></i> Income Ratio
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                RQMT Submitted
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                RQMT Reviewed
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-thumbs-up text-primary mr-1"></i> Recommended
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-tag text-primary mr-1"></i> State
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                <i class="la la-check-circle text-primary mr-1"></i> Approved
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                Released Date
                                            </th>
                                            <th class="text-left whitespace-no-wrap font-weight-bolder text-uppercase text-dark-75 fs-7">
                                                Received Date
                                            </th>
                                            <td></td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($borrowerApplications as $borrowerApplication)
                                            <tr class="border-bottom">
                                                <td class="text-left whitespace-no-wrap line-height-md d-flex align-items-center">
                                                    @if ($borrowerApplication->loan->borrower->image)
                                                        <a href="{{ $borrowerApplication->loan->borrower->image }}"
                                                            target="_blank" class="img-thumbnail mr-3 shadow-sm" style="border-radius: 8px; padding: 3px;">
                                                            <img src="{{ $borrowerApplication->loan->borrower->image }}"
                                                                class="rounded-sm" alt="image"
                                                                style="
                                                            min-width: 40px;
                                                            max-width:40px;
                                                            min-height: 40px;
                                                            max-height:40px;
                                                            object-fit: cover;">
                                                        </a>
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3 shadow-sm" style="border-radius: 8px;">
                                                            <div class="symbol-label text-md font-weight-bold">
                                                                {{ getNameInitials($borrowerApplication->personnel_name) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <a href="{{ route('loans.show', $borrowerApplication->loan_id) }}"
                                                            class="text-primary line-height-sm d-block font-weight-bolder">
                                                            {{ $borrowerApplication->personnel_name }}
                                                        </a>
                                                        <div class="d-flex align-items-center">
                                                            <i class="la la-building text-muted mr-1"></i>
                                                            <span class="text-sm text-muted">{{ $borrowerApplication->company }}</span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-left whitespace-no-wrap">
                                                    @if ($borrowerApplication->requested_amount)
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light-primary rounded p-2 mr-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                                <i class="la la-dollar-sign text-primary font-weight-boldest"></i>
                                                            </div>
                                                            <span class="text-dark-75 line-height-sm font-weight-bolder font-size-lg">
                                                                ₱ {{ number_format($borrowerApplication->requested_amount ?? 0, 2) }}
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

                                                <td class="text-left whitespace-no-wrap">
                                                    @php
                                                        $ratioAssessment = $borrowerApplication->getIncomeToPaymentRatioAssessment();
                                                    @endphp
                                                    
                                                    @if($ratioAssessment['description'] !== 'N/A')
                                                        <div class="d-flex align-items-center">
                                                            <div class="d-flex align-items-center justify-content-center px-3 py-2 rounded shadow-sm" 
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
                                                
                                                <td class="text-left whitespace-no-wrap">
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

                                                <td class="text-left whitespace-no-wrap">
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

                                                <td class="text-left whitespace-no-wrap">
                                                    @if ($borrowerApplication->is_recommended)
                                                        <div class="d-flex align-items-center">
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

                                                <td class="text-left whitespace-no-wrap">
                                                    @switch($borrowerApplication->state)
                                                        @case(App\Enums\BorrowerApplicationState::IN_PROGRESS)
                                                            <div class="d-flex align-items-center">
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
                                                            <div class="d-flex align-items-center">
                                                                <div class="bg-success rounded-circle mr-2" style="width: 8px; height: 8px;"></div>
                                                                <span class="font-weight-bold text-success">
                                                                    Approved
                                                                </span>
                                                            </div>
                                                        @break

                                                        @case(App\Enums\BorrowerApplicationState::REJECTED)
                                                            <div class="d-flex align-items-center">
                                                                <div class="bg-danger rounded-circle mr-2" style="width: 8px; height: 8px;"></div>
                                                                <span class="font-weight-bold text-danger">
                                                                    Rejected
                                                                </span>
                                                            </div>
                                                        @break
                                                    @endswitch
                                                </td>

                                                <td class="text-left whitespace-no-wrap">
                                                    @if ($borrowerApplication->approved_amount)
                                                        <div class="d-flex align-items-center">
                                                            <div class="d-flex flex-column">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-light-success rounded-circle p-1 mr-2" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                                                        <i class="la la-check text-success"></i>
                                                                    </div>
                                                                    <span class="font-weight-bolder text-dark-75">
                                                                        ₱ {{ number_format($borrowerApplication->approved_amount ?? 0, 2) }}
                                                                    </span>
                                                                </div>
                                                                @if (!$borrowerApplication->released_date)
                                                                    <button
                                                                        wire:click="openApprovedAmount({{ $borrowerApplication->id }})"
                                                                        class="btn btn-sm btn-icon btn-light-primary mt-2 shadow-sm" style="border-radius: 6px;">
                                                                        <i class="la la-pencil-alt"></i>
                                                                    </button>
                                                                @endif
                                                            </div>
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
                                                </td>

                                                <td class="text-center whitespace-no-wrap">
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
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="d-flex justify-content-around">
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
                                                <td class="text-right">
                                                    <div class="d-flex justify-content-end align-items-center">
                                                        <a href="{{ route('borrowers.loanApplicationDetails', [$borrowerApplication->loan_id, $borrowerApplication->id]) }}"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1 shadow-sm" style="border-radius: 6px;" title="View loan application details" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="w-100 d-flex justify-content-center">
                                    <div class="d-flex flex-col align-items-center bg-light-secondary p-8 rounded shadow-sm" style="border: 1px dashed #d3d3d3;">
                                        <span class="svg-icon svg-icon-primary svg-icon-6x">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24"
                                                        height="24" />
                                                    <path
                                                        d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                        fill="#000000" opacity="0.3" />
                                                    <path
                                                        d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                        fill="#000000" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="text-lg text-dark mt-5 font-weight-bold">
                                            There are currently no borrower applications.
                                        </span>
                                    </div>
                                </div>
                            @endif

                            @if (method_exists($borrowerApplications, 'links'))
                                <div class="d-flex justify-content-center mt-5">
                                    {{ $borrowerApplications->links() }}
                                </div>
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
