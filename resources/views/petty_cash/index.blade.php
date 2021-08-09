@extends('layouts.admin')

@section('title', 'Petty Cashes')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Petty Cashes</a>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')

    @livewire('petty-cashes.index')

@endsection
