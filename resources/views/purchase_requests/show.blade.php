@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Purchase Request Details</span>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            @if($purchaseRequest->state == App\Enums\PurchaseRequestState::REVIEW() && (auth()->user()->hasAnyRole(['Super Admin', 'Manager'])))
                <a class="btn btn-sm btn-danger m-2 float-right"
                    href="{{ route('purchaseRequests.comment', $purchaseRequest->id) }}">
                    <i class="la la-remove"></i> Reject
                </a>

                <form action="{{ route('purchaseRequests.approve', $purchaseRequest->id) }}" method="POST">
                    @csrf

                    <button class="btn btn-sm btn-success m-2 mr-5 float-right" type="submit">
                        <i class="la la-check"></i> Approve
                    </button>
                </form>
            @endif

            @if(($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() 
                || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED()) 
                && $purchaseRequest->purchaseRequestItems->isNotEmpty())
                <form action="{{ route('purchaseRequests.review', $purchaseRequest->id) }}" method="POST">
                    @csrf

                    <button class="btn btn-sm btn-success m-2 mr-5 float-right" type="submit">
                        <i class="la la-check"></i> Ready for Review
                    </button>
                </form>
            @endif
        </div>
        
        <div class="col-lg-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Purchase Request Info
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Purchase Request No.</span>
                                            </td>
                                            <td>
                                                {{ $purchaseRequest->name }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Description</span>
                                            </td>
                                            <td>
                                                {{ $purchaseRequest->description }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Gross Amount</span>
                                            </td>
                                            <td>
                                                @money($purchaseRequest->total_amount ?? 0, 'PHP')
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date Created</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->created_at)) }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date Updated</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->updated_at)) }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> State</span>
                                            </td>
                                            <td>
                                                {{ $purchaseRequest->state }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        
                                        @if ($purchaseRequest->supplier)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Supplier</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('suppliers.show', $purchaseRequest->supplier->id) }}">
                                                        {{ $purchaseRequest->supplier->name }}
                                                    </a>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        @if ($purchaseRequest->purchasePlannings->isNotEmpty())
                                            @php
                                                $purchasePlanning = $purchaseRequest->purchasePlannings()->first();
                                            @endphp
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Purchase Planning</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}">
                                                        {{ $purchasePlanning->description }} ({{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') . ' - ' . Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }})
                                                    </a>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Volume</span>
                                            </td>
                                                <td>
                                                    @if($purchaseRequest->volume)
                                                        {{ number_format($purchaseRequest->volume, 2) }}
                                                    @endif
                                                </td>
                                            <td class="text-right">
                                                @if($purchaseRequest->purchaseRequestItems->isNotEmpty())
                                                    <a href="{{ route('purchaseRequests.calculateVolume', $purchaseRequest->id) }}" class="btn btn-sm btn-primary">
                                                        Calculate Volume
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Weight</span>
                                            </td>
                                            <td>
                                                @if($purchaseRequest->weight)
                                                {{ number_format($purchaseRequest->weight, 2) }}
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                @if($purchaseRequest->purchaseRequestItems->isNotEmpty())
                                                    <a href="{{ route('purchaseRequests.calculateWeight', $purchaseRequest->id) }}" class="btn btn-sm btn-primary">
                                                        Calculate Weight
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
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
    </div>
    @livewire('purchase-request-items.index' , ['purchaseRequestId' => $purchaseRequest->id])
@endsection
