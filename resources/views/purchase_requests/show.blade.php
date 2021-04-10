@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-primary">Purchase Requests</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Request Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">

        @if($purchaseRequest->state == App\Enums\PurchaseRequestState::REVIEW() && (auth()->user()->isSuperAdmin() || auth()->user()->isManager()))
            <a class="btn btn-danger font-weight-bolder m-2 float-right"
                href="{{ route('purchaseRequests.comment', $purchaseRequest->id) }}">
                <i class="icon-xl la la-remove"></i> Reject
            </a>

            <form action="{{ route('purchaseRequests.approve', $purchaseRequest->id) }}" method="POST">
                @csrf

                <button class="btn btn-success font-weight-bolder m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Approve
                </button>
            </form>
        @endif

        @if(($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() 
            || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED()) 
            && $purchaseRequest->purchaseRequestItems->isNotEmpty())
            <form action="{{ route('purchaseRequests.review', $purchaseRequest->id) }}" method="POST">
                @csrf

                <button class="btn btn-success font-weight-bolder m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Ready for Review
                </button>
            </form>
        @endif
    </div>

    {{-- Purchase Request --}}
    <div class="col-lg-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Request Info
                    </h3>
                </div>

                @if($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('purchaseRequests.edit', $purchaseRequest->id) }}"
                        class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('purchaseRequests.destroy', $purchaseRequest->id)}}"
                        method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                    <!--end::Button-->
                </div>
                @endif

            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    {{-- Name --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->name }}
                                        </td>
                                    </tr>
                                    {{-- Name --}}

                                    {{-- Description --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Description</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->description }}
                                        </td>
                                    </tr>
                                    {{-- Description --}}

                                    {{-- Description --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Amount</span>
                                        </td>
                                        <td>
                                            @money($purchaseRequest->total_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                    {{-- Description --}}

                                    {{-- Date Created --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date Created</span>
                                        </td>
                                        <td>
                                            {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->created_at)) }}
                                        </td>
                                    </tr>
                                    {{-- Date Created --}}

                                    {{-- Date Updated --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date Updated</span>
                                        </td>
                                        <td>
                                            {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->updated_at)) }}
                                        </td>
                                    </tr>
                                    {{-- Date Updated --}}

                                    {{-- State --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> State</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->state }}
                                        </td>
                                    </tr>
                                    {{-- State --}}

                                </tbody>

                            </table>
                            <!--end: Datatable-->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Purchase Request --}}

    {{-- Comments --}}
    @if($purchaseRequest->comments->isNotEmpty())
        <div class="col-lg-12">
            <div class="card card-custom mb-10">

                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Comment
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        @foreach($purchaseRequest->comments as $comment)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Comment #{{ $loop->iteration }}</span>
                                            </td>
                                            <td>
                                                {{ $comment->comment }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
    {{-- Comments --}}
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Request Item
            </h3>
        </div>
        @if($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED())
            <div class="card-toolbar">
                <a href="{{ route('purchaseRequestItems.create', [$purchaseRequest->id]) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Add Item
                </a>
            </div>
        @endif
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="{{ route('purchaseRequests.show', $purchaseRequest->id) }}" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchPurchaseRequestItem" value="{{ request()->searchPurchaseRequestItem }}" placeholder="Search for..."/>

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
                <div class="col-md-12 table-responsive">
                    @if($purchaseRequestItems->isNotEmpty())
                        {{-- Purchase Request Items Table --}}
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Supplier</th>
                                    <th>Quantity</th>
                                    <th class="text-center">Unit Of Measurement</th>
                                    <th>Price</th>
                                    <th class="text-center">Discount Rate</th>
                                    <th>Discounted Price</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchaseRequestItems as $purchaseRequestItem)
                                    @php $totalSizeQuantity = 0 @endphp

                                    @foreach($purchaseRequestItem->sizes as $size)
                                        @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($purchaseRequestItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ Storage::url('/' . $purchaseRequestItem->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $purchaseRequestItem->item->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center"  style="height: 50px" alt="{{ $purchaseRequest->item->name }} item.">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($purchaseRequestItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('items.show', $purchaseRequestItem->item->id) }}">
                                                                {{ $purchaseRequestItem->item->name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($purchaseRequestItem->supplier)
                                                                <a href="{{ route('suppliers.show', $purchaseRequestItem->supplier->id) }}">
                                                                    {{ $purchaseRequestItem->supplier->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-10">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $size->pivot->total }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-10">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $size->name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->supplier_price, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseRequestItem->discount_rate }}%
                                                </span>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->discounted_price ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->discounted_price * ($size->pivot->total 
                                                                * $size->quantity) ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                    <div class="d-inline-flex">
                                                        <a href="{{ route('purchaseRequestItems.edit', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                            class="btn btn-sm btn-clean btn-icon">
                                                            <i class="la la-edit"></i>
                                                        </a>

                                                        <form class="d-inline" action="{{ route('purchaseRequestItems.destroy', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                                <i class="la la-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if($purchaseRequestItem->quantity > $totalSizeQuantity)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($purchaseRequestItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ Storage::url('/' . $purchaseRequestItem->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $purchaseRequestItem->item->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center"  style="height: 50px" alt="{{ $purchaseRequest->item->name }} item.">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($purchaseRequestItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('items.show', $purchaseRequestItem->item->id) }}">
                                                                {{ $purchaseRequestItem->item->name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($purchaseRequestItem->supplier)
                                                                <a href="{{ route('suppliers.show', $purchaseRequestItem->supplier->id) }}">
                                                                    {{ $purchaseRequestItem->supplier->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseRequestItem->quantity - $totalSizeQuantity }}
                                                </span>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-10">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            Piece
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->supplier_price, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseRequestItem->discount_rate }}%
                                                </span>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->discounted_price ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($purchaseRequestItem->discounted_price * ($purchaseRequestItem->quantity 
                                                                - $totalSizeQuantity) ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                    <div class="d-inline-flex">
                                                        <a href="{{ route('purchaseRequestItems.edit', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                            class="btn btn-sm btn-clean btn-icon">
                                                            <i class="la la-edit"></i>
                                                        </a>

                                                        <form class="d-inline" action="{{ route('purchaseRequestItems.destroy', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                                <i class="la la-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        {{-- Purchase Request Items Table --}}
                    @endif

                    @if(method_exists($purchaseRequestItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseRequestItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
