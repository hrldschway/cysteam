@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Expenses</a>
    </li>
@endsection

@section('content')

    @livewire('expenses.index')

@endsection
