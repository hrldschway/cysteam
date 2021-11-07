@extends('layouts.admin')

@section('title', 'Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')

    @livewire('inventory-adjustments.index', ['startDate' => request()->start, 'endDate' => request()->end])

@endsection
