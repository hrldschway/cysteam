@extends('layouts.admin')

@section('title', 'Create Claim Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('claimTypes.index') }}" class="text-primary">Overview</a>
    </li>
@endsection

@section('content')

@livewire('claim-type.index')

@endsection