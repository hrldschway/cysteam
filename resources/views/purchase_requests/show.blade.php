@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('content')

<div class="row">
    <div class="col-lg-12">

        @if($purchaseRequest->state == $purchaseRequestStates['REVIEW'])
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

        @if($purchaseRequest->state == $purchaseRequestStates['IN_PROGRESS'] || $purchaseRequest->state ==
        $purchaseRequestStates['REJECTED'])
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

                @if($purchaseRequest->state != $purchaseRequestStates['APPROVED'])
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

                                    {{-- Date Created --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date Created</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->created_at }}
                                        </td>
                                    </tr>
                                    {{-- Date Created --}}

                                    {{-- Date Updated --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date Updated</span>
                                        </td>
                                        <td>
                                            {{ $purchaseRequest->updated_at }}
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

@if($purchaseRequest->state == $purchaseRequestStates['APPROVED'])
{{-- Items table --}}
<x-items-table :items="$purchaseRequestItems" :modelName="'PurchaseRequestItem'"
    :columns="['medicine:name', 'supplier:name', 'quantity', 'price']"
    :header="['routeParameters' => $purchaseRequest->id]" :actionLinks="['none']" :hideCardToolbar="true" />
{{-- Items table --}}
@else
{{-- Items table --}}
<x-items-table :items="$purchaseRequestItems" :modelName="'PurchaseRequestItem'"
    :columns="['medicine:name', 'supplier:name', 'quantity', 'price']"
    :header="['routeParameters' => $purchaseRequest->id]" :actionLinks="['edit', 'destroy']"
    :actionLinkParameters="[$purchaseRequest->id]" />
{{-- Items table --}}
@endif

@endsection
