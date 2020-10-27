@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('content')

<div class="row">
    <div class="col-lg-12">

        @if($purchaseRequest->state == $REVIEW)
            <a class="btn btn-danger font-weight-bolder m-2 float-right" href="{{ route('purchaseRequests.comment', $purchaseRequest->id) }}">
                <i class="icon-xl la la-remove"></i> Reject
            </a>

            <form action="{{ route('purchaseRequests.approve', $purchaseRequest->id) }}" method="POST">
                @csrf
                
                <button class="btn btn-success font-weight-bolder m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Approve
                </button>
            </form>
        @endif

        @if($purchaseRequest->state == $IN_PROGRESS || $purchaseRequest->state == $REJECTED)
            <form action="{{ route('purchaseRequests.review', $purchaseRequest->id) }}" method="POST">
                @csrf

                <button class="btn btn-success font-weight-bolder m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Ready for Review
                </button>
            </form>
        @endif
    </div>
</div>
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Request Info
            </h3>
        </div>

        @if($purchaseRequest->state != $APPROVED)
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('purchaseRequests.edit', $purchaseRequest->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>

                <form class="d-inline" action="{{ route('purchaseRequests.destroy', $purchaseRequest->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2"
                        type="submit">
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
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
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

                    @if($purchaseRequest->comments->count())
                        <h3 class="mt-10 text-center">Comments</h3>

                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>

                                {{-- Comments --}}
                                @foreach($purchaseRequest->comments as $comment)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Comment #{{ $comment->id }}</span>
                                        </td>
                                        <td>
                                            {{ $comment->comment }}
                                        </td>
                                    </tr>
                                @endforeach
                                {{-- Comments --}}

                            </tbody>

                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@if($purchaseRequest->state == $APPROVED)
    {{-- Items table --}}
    <x-items-table 
        :items="$purchaseRequestItems" 
        :modelName="'PurchaseRequestItem'" 
        :columns="['medicine:name', 'quantity', 'price', 'state', 'supplier:name']" 
        :header="['routeParameters' => $purchaseRequest->id]" 
        :actionLinks="['edit', 'destroy']" 
        :actionLinkParameters="[$purchaseRequest->id]"
        :hideCardToolbar="true"
    />
    {{-- Items table --}}
@else
    {{-- Items table --}}
    <x-items-table :items="$purchaseRequestItems" :modelName="'PurchaseRequestItem'" :columns="['medicine:name', 'quantity', 'price', 'state', 'supplier:name']" :header="['routeParameters' => $purchaseRequest->id]" :actionLinks="['edit', 'destroy']" :actionLinkParameters="[$purchaseRequest->id]" />
        {{-- Items table --}}
@endif

@endsection
