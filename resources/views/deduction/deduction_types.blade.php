@extends('layouts.admin')

@section('title', 'Deduction Types')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payments.create', [$collection->id, $collectionTransaction->id]) }}" 
            class="text-muted">
            Payment Form
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('deduction.deduction-types.index')
@endsection