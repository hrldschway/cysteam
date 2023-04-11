@extends('layouts.admin')

@section('title', 'Performance')

@section('breadcrumb-items')
    @if(!auth()->user()->hasExactRoles('Agent'))
        <li class="breadcrumb-item">
            <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.dashboard', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Performance</span>
    </li>
@endsection

@section('content')
    <div class="w-100 h-100 d-flex justify-content-center align-items-center">
        <span class="text-dark-75 font-weight-bolder" style="font-size: 70px">
            Coming soon.
        </span>
    </div>
@endsection
