<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Requests
            </h3>
        </div>
        <div class="card-toolbar">
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Generate Purchase Request
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    @foreach(App\Enums\PurchaseRequestDateRange::getValues() as $dateRange)
                        <form action="{{ route('purchaseRequests.createFromRange', Str::slug($dateRange)) }}" method="POST">
                            @csrf
                            <input type="submit" value="{{ $dateRange }}" class="dropdown-item">
                        </form>
                    @endforeach
                    <a class="dropdown-item" href="{{ route('purchaseRequests.create') }}">Create Purchase Request</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedState" name="state" id="state" class="form-control searchable-select" style="width: 72%">
                            <option>All</option>
                            @foreach($purchaseRequestStates as $purchaseRequestState)
                                <option value="{{ $purchaseRequestState }}">{{ $purchaseRequestState }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Status<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($purchaseRequests->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Name</th>
                                    <th>Total Amount</th>
                                    <th>State</th>
                                    <th>Date Created</th>
                                    <th>Date Updated</th>
                                    <th style="width: 15%;"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($purchaseRequests as $purchaseRequest)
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
                                                    @if($purchaseRequest->user && $purchaseRequest->user->isPurchaser())
                                                        <span class="label label-lg label-primary label-inline w-60 font-weight-bold py-3">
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
                                                        {{ date_format($purchaseRequest->created_at, 'F j, Y')  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date_format($purchaseRequest->updated_at, 'F j, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            @if($purchaseRequest->state != App\Enums\PurchaseRequestState::GENERATING)
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>

                                                    @if($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                        <a href="{{ route('purchaseRequests.edit', $purchaseRequest->id) }}"
                                                            class="btn btn-sm btn-clean btn-icon">
                                                            <i class="la la-edit"></i>
                                                        </a>

                                                        <button wire:click="confirm({{ $purchaseRequest->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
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

                    @if(method_exists($purchaseRequests, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseRequests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#state').on('change', function (e) {
            @this.set('selectedState', e.target.value);
        });
    </script>
    <script>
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
    </script>
@endpush