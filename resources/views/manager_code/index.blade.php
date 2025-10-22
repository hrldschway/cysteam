@extends('layouts.admin')

@section('title', 'Manager\'s Codes')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('manager-codes.index')
@endsection