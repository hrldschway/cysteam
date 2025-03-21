@extends('layouts.admin')


@section('title', 'Savings Account Types')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="#"" class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('savings-account.types.index')
@endsection