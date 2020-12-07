<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Requests
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('purchaseRequests.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> New Record
            </a>
            <!--end::Button-->
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchPurchaseRequest" value="{{ request()->searchPurchaseRequest }}" placeholder="Search for..."/>

                            <input type="hidden" name="state" value="{{ $state }}">

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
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
                                                @if (isset($purchaseRequest->medias) && $purchaseRequest->medias->isNotEmpty())
                                                    <img src="{{ Storage::url('/' . $purchaseRequest->medias()->first()->id . '/' . $purchaseRequest->medias()->first()->file_name) }}" class="img-thumbnail text-center"  style="height: 60px" alt="">
                                                @else
                                                    <div class="symbol symbol-60 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($purchaseRequest->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ $purchaseRequest->name }}
                                                    </span>
                                                    @if($purchaseRequest->user && $purchaseRequest->user->isTrucking())
                                                        <span class="label label-lg label-primary label-inline w-60 font-weight-bold py-3">
                                                            {{ $userRoles['TRUCKING'] }}
                                                        </span>
                                                    @endif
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
                                                        {{ date_format($purchaseRequest->created_at, 'Y-m-d')  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date_format($purchaseRequest->updated_at, 'Y-m-d') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>

                                            @if($state != $purchaseRequestStates['APPROVED'])
                                                <a href="{{ route('purchaseRequests.edit', $purchaseRequest->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>

                                                <form class="d-inline" action="{{ route('purchaseRequests.destroy', $purchaseRequest->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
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
