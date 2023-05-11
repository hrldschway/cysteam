@extends('layouts.admin')

@section('title', 'Chart Of Accounts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('accounting.chart-of-accounts.index')
@endsection
