@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Payables</a>
    </li>
@endsection

@section('content')
<div>
    
</div>
<div class="row">
    <div class="col-lg-12">
        <a href="{{ route('payables.exportPayable') }}" 
            class="btn btn-primary font-weight-bolder m-2 float-right">
            <span class="navi-icon">
                <i class="la la-download"></i>
            </span>
            <span class="navi-text">Export</span>
        </a>
    </div>
</div>
    @livewire('payable.index')
@endsection