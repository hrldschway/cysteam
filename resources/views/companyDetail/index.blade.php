@extends('layouts.admin')

@section('title', 'Company Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('company-details.index')
@endsection