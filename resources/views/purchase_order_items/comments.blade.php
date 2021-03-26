@extends('layouts.admin')

@section('title', 'Purchase Request Remarks')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.show', $purchaseOrderItem->purchaseOrder->id) }}" class="text-primary">Purchase Order</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Comment</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Comment </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="@if($purchaseOrderItem->state == $purchaseOrderItemStates['COMPLETED']) {{ route('purchaseOrderItems.commentStore', [$purchaseOrder->id, $purchaseOrderItem->id]) }} @else {{ route('purchaseOrderItems.pending', [$purchaseOrder->id, $purchaseOrderItem->id]) }} @endif">
                        @csrf

                        {{-- Comment --}}
                        <div class="form-group row">
                            <label for="comment" class="col-md-4 col-form-label text-md-right">Comment:</label>

                            <div class="col-md-6">
                                <textarea id="comment" placeholder="Enter comment." class="form-control @error('comment') is-invalid @enderror" rows="3" name="comment" required>{{ old('comment') }}</textarea>

                                @error('comment')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Comment --}}

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Card-->
        </div>
    </div>

    @if($purchaseOrderItem->comments->isNotEmpty())
    <div class="row">
        <div class="col-md-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Comments</h3>
                    </div>
                </div>
                <div class="card-body">
                    <!--begin::Example-->
                    <div class="example example-basic">
                        <div class="example-preview">
                            <div class="timeline timeline-justified timeline-4">
                                <div class="timeline-bar"></div>
                                <div class="timeline-items">
                                    @foreach($purchaseOrderItem->comments as $comment)
                                        <div class="timeline-item">
                                            <div class="timeline-badge">
                                                <div class="bg-primary"></div>
                                            </div>

                                            <div class="timeline-label">
                                                <span class="text-primary font-weight-bold">{{ date('F j, Y H:i:s A', strtotime($comment->created_at)) }}</span>
                                            </div>

                                            <div class="timeline-content">
                                                {{ $comment->comment }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="timeline-bar"></div>

                            </div>
                        </div>
                    </div>
                    <!--end::Example-->

                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
    @endif
@endsection
