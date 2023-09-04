@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('expenses.index')
@endsection
