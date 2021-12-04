@extends('layouts.admin')

@section('title', 'Bad Order Items')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
@livewire('reports.bad-order-items')
@endsection
