@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Expenses</a>
    </li>
@endsection

@section('content')

    @livewire('expenses.index')

@endsection
