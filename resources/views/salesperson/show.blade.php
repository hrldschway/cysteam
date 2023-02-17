@extends('layouts.admin')

@section('title', 'Show Salesperson')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
@endsection

@section('content')
    Statistics
@endsection
