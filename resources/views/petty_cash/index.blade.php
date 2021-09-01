@extends('layouts.admin')

@section('title', 'Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

    @livewire('petty-cashes.index')

@endsection
