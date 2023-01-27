@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Request Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">

        @if($purchaseRequest->state == App\Enums\PurchaseRequestState::REVIEW() && (auth()->user()->hasAnyRole(['Super Admin', 'Manager'])))
            <a class="btn btn-danger m-2 float-right"
                href="{{ route('purchaseRequests.comment', $purchaseRequest->id) }}">
                <i class="icon-xl la la-remove"></i> Reject
            </a>

            <form action="{{ route('purchaseRequests.approve', $purchaseRequest->id) }}" method="POST">
                @csrf

                <button class="btn btn-success m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Approve
                </button>
            </form>
        @endif

        @if(($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() 
            || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED()) 
            && $purchaseRequest->purchaseRequestItems->isNotEmpty())
            <form action="{{ route('purchaseRequests.review', $purchaseRequest->id) }}" method="POST">
                @csrf

                <button class="btn btn-success m-2 mr-5 float-right" type="submit">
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
                                            <span class="text-muted"> Purchase Request No.</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->name }}
                                        </td>
                                        <td></td>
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
                                        <td></td>
                                    </tr>
                                    {{-- Description --}}

                                    {{-- Description --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Gross Amount</span>
                                        </td>
                                        <td>
                                            @money($purchaseRequest->total_amount ?? 0, 'PHP')
                                        </td>
                                        <td></td>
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
                                        <td></td>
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
                                        <td></td>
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
                                        <td></td>
                                    </tr>
                                    {{-- State --}}

                                    {{-- Supplier --}}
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
                                    {{-- Supplier --}}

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

@livewire('purchase-request-items.index' , ['purchaseRequestId' => $purchaseRequest->id])

@endsection
