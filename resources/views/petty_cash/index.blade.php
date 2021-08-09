@extends('layouts.admin')

@section('title', 'Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Petty Cash</a>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')

    @livewire('petty-cashes.index')

@endsection
