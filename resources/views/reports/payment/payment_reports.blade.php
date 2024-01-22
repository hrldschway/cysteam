@extends('layouts.admin')

@section('title', 'Payment Reports')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('reports.payments.index', ['start' => request()->start, 'end' => request()->end])
@endsection