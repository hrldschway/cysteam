@extends('layouts.admin')

@section('title', 'Reason Overview')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('reasons.index')
@endsection
