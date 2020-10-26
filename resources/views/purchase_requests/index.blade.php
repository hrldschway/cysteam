@extends('layouts.admin')

@section('title', 'Purchase Requests')

@section('content')

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                State
            </h3>
        </div>
        <div class="card-toolbar">
            <div class="form-inline">
            <form action="{{ route('purchaseRequests.index') }}" method="GET">
                <select id="state" name="state" class="form-control">
                    @foreach($purchaseRequestStates as $purchaseRequestState)
                        <option value="{{ $purchaseRequestState }}" @if($state == $purchaseRequestState) {{ 'selected=selected' }} @endif>{{ ucwords($purchaseRequestState) }}</option>
                    @endforeach
                </select>
                
                <input class="btn btn-primary" type="submit" value="Filter"/>
            </form>
            </div>
        </div>
    </div>
</div>

<div id="purchase-requests">
    @include('purchase_requests._list')
</div>

@endsection