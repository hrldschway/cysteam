@extends('layouts.admin')

@section('title', 'Purchase Request Remarks')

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
@endsection
