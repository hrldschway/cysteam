<div class="row">
    <div class="col-12 d-flex justify-content-between my-2">
        <div>
            @if ($pendingDocumentHistoryId && !$pendingDocumentHistoryFilePath)
                <div wire:poll="checkPendingDocumentHistory({{ $pendingDocumentHistoryId }})">
                </div>
            @endif

            @if ($pendingDocumentHistoryFilePath)
                <div class="alert alert-success cursor-pointer" role="alert">
                    Your requested purchase request summary is now ready!
                    <a href="{{ $completedDocumentHistoryDocumentLink }}" class="alert-link">
                        Download
                    </a>
                </div>
            @endif
        </div>
        <div>
            <div class="dropdown dropdown-inline">
                <button class="btn btn-white dropdown-toggle font-weight-bolder" type="button" id="dropdownMenuButton"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Generate Purchase Request
                </button>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Purchase Request For:
                            </span>
                        </li>

                        @foreach (App\Enums\PurchaseRequestDateRange::getValues() as $dateRange)
                            <li class="navi-item">
                                <form method="POST"
                                    action="{{ route('purchaseRequests.createFromRange', Str::slug($dateRange)) }}">
                                    @csrf
                                    <input type="submit" value="{{ $dateRange }}" class="dropdown-item">
                                </form>
                            </li>
                        @endforeach

                        <li class="navi-item">
                            <a class="dropdown-item" href="{{ route('purchaseRequests.create') }}">
                                Create Purchase Request
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-white font-weight-bolder no-printme dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Quick Actions
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Select Action:
                            </span>
                        </li>

                        <li class="navi-item">
                            <a wire:click="checkIfCanGeneratePurchaseRequestSummaryExportDocument"
                                class="navi-link cursor-pointer">
                                <span class="navi-icon">
                                    <i class="la la-download"></i>
                                </span>
                                <span class="navi-text">
                                    Generate Purchase Request Summary
                                </span>
                            </a>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('documentHistories.index', ['documentType' => Str::slug(App\Enums\DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY)]) }}"
                                target="_blank" class="navi-link cursor-pointer">
                                <span class="navi-icon">
                                    <i class="la la-file-excel"></i>
                                </span>
                                <span class="navi-text">
                                    View Generated Purchase Request Summaries
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Request
                    </h3>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex align-items-center justify-content-center flex-wrap">
                        <div class='input-group' id='purchase-request-date-filter'>
                            <input type='text' class="form-control" readonly placeholder="Filter by date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row justify-content-between">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="searchQuery" type="text" class="form-control"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div wire:ignore>
                            <div class="input-group">
                                <select wire:model="selectedState" name="state" id="state"
                                    class="form-control searchable-select" style="width: 72%">
                                    <option value="All">
                                        All
                                    </option>
                                    @foreach ($purchaseRequestStates as $purchaseRequestState)
                                        <option value="{{ $purchaseRequestState }}">
                                            {{ $purchaseRequestState }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text" type="submit">
                                        Status <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            @if ($purchaseRequests->isNotEmpty())
                                <!--begin: Datatable-->
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Name</th>
                                            <th>Total Amount</th>
                                            <th>State</th>
                                            <th>Date Created</th>
                                            <th>Purchase Planning</th>
                                            <th style="width: 15%;"></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($purchaseRequests as $purchaseRequest)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-60 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($purchaseRequest->name, 0, 3)) }}
                                                            </div>
                                                        </div>

                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                                {{ $purchaseRequest->name }}
                                                            </span>
                                                            <span class="text-muted font-weight-bold">
                                                                #{{ $purchaseRequest->id }}
                                                            </span>
                                                            @if ($purchaseRequest->user && $purchaseRequest->user->hasRole('Purchaser'))
                                                                <span
                                                                    class="label label-lg label-primary label-inline w-60 font-weight-bold py-3">
                                                                    {{ $userRoles['PURCHASER'] }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($purchaseRequest->total_amount ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $purchaseRequest->state }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ date_format($purchaseRequest->created_at, 'F j, Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            @if ($purchaseRequest->purchasePlannings->isNotEmpty())
                                                                @php
                                                                    $purchasePlanning = $purchaseRequest->purchasePlannings()->first();
                                                                @endphp
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    <a
                                                                        href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}">
                                                                        {{ $purchasePlanning->description }}
                                                                        ({{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') . ' - ' . Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }})
                                                                    </a>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-right">
                                                    @if ($purchaseRequest->state != App\Enums\PurchaseRequestState::GENERATING)
                                                        <div class="d-inline-flex">
                                                            <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}"
                                                                class="btn btn-sm btn-clean btn-icon">
                                                                <i class="la la-eye"></i>
                                                            </a>

                                                            @if ($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                                <a href="{{ route('purchaseRequests.edit', $purchaseRequest->id) }}"
                                                                    class="btn btn-sm btn-clean btn-icon">
                                                                    <i class="la la-edit"></i>
                                                                </a>

                                                                <button
                                                                    wire:click="confirm({{ $purchaseRequest->id }})"
                                                                    class="btn btn-sm btn-clean btn-icon"
                                                                    type="submit">
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!--end: Datatable-->
                            @endif

                            @if (method_exists($purchaseRequests, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $purchaseRequests->links() }}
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
        $(document).ready(function(e) {
            renderPurchaseRequestDateFilter();

            $('#state').on('change', function(e) {
                @this.set('selectedState', e.target.value);
            });

            window.addEventListener('swal:confirm', event => {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete purchase request!",
                    cancelButtonText: "No, cancel!",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        @this.confirmDelete(event.detail.purchaseRequestId);
                    }
                });
            });
        });

        function renderPurchaseRequestDateFilter() {
            $('#purchase-request-date-filter').daterangepicker({
                buttonClasses: ' btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            }, function(start, end, label) {
                @this.set('startDate', start.format('YYYY-MM-DD'));
                @this.set('endDate', end.format('YYYY-MM-DD'));
                $('#purchase-request-date-filter .form-control')
                    .val(start.format('MMM DD, YYYY') + ' - ' + end.format('MMM DD, YYYY'));
            });
        }
    </script>
@endpush
