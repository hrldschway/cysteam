@extends('layouts.admin')

@section('title', 'Create Claim Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('claim-type.index')

@endsection