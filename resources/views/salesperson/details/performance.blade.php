@extends('layouts.admin')

@section('title', 'Performance')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.show', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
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
