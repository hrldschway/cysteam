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
            <button wire:click="$emit('openModal', 'purchase-requests.form')" class="btn btn-sm btn-primary">
                <i class="flaticon-add icon-md"icon-md"></i>
                Create Purchase Request
            </button>
            <div class="dropdown dropdown-inline ml-1">
                <button class="btn btn-sm btn-white dropdown-toggle font-weight-bolder" type="button" id="dropdownMenuButton"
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
                    </ul>
                </div>
            </div>

            <div class="dropdown dropdown-inline ml-1">
                <a href="#" class="btn btn-sm btn-white font-weight-bolder no-printme dropdown-toggle"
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
                <div class="col-md-12 px-0 d-flex">
                    <div class="col-md-6 pr-2 pl-0">
                        <div class="form-group mb-0">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 pr-0 pl-2">
                        <div wire:ignore>
                            <div class="input-group">
                                <select wire:model="selectedState" name="state" id="state"
                                    class="form-control searchable-select">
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
                <div wire:loading class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">Loading...</span>
                    </div>
                </div>

                <div wire:loading.remove class="dataTables_wrapper dt-bootstrap4 no-footer">
                    @if ($purchaseRequests->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="whitespace-no-wrap">Purchase Request No.</th>
                                    <th>Supplier</th>
                                    <th>Total Amount</th>
                                    <th>State</th>
                                    <th>Date Created</th>
                                    <th style="width: 15%;"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($purchaseRequests as $purchaseRequest)
                                    <tr>
                                        <td class="whitespace-no-wrap">
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ $purchaseRequest->name }}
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
                                            @if($purchaseRequest->supplier)
                                                <a href="{{ route('suppliers.show', $purchaseRequest->supplier_id) }}">
                                                    {{ $purchaseRequest->supplier->name }}
                                                </a>
                                            @endif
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
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View purchase request details" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>

                                                    @if ($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                        <a wire:click="$emit('openModal', 'purchase-requests.form', {{ json_encode(['purchaseRequestId' => $purchaseRequest->id]) }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update purchase request" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                    <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                        <a wire:click="delete({{ $purchaseRequest->id }})"
                                                            class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete purchase request" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                    <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if (method_exists($purchaseRequests, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $purchaseRequests->links() }}
                            </div>
                        @endif
                    @else
                        @if ($search)
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12 d-flex py-10">
                                <div class="col-xl-6">
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('images/svg/prs.svg') }}" />
                                    </div>
                                </div>
                                <div class="col-xl-6 d-flex align-items-center">
                                    <div class="">
                                        <div class="text-justify">
                                            <span class="text-xl">
                                                A purchase requisition form is an internal document used by an employee to purchase goods or services on behalf of their firm. These purchases may be for business operations (such as office supplies), inventory, or manufacturing inputs.
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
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
