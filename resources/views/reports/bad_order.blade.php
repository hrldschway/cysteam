@extends('layouts.admin')

@section('title', 'Bad Orders')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
@livewire('reports.bad-orders')
@endsection
