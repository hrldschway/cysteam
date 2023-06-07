@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $customer->id) }}" class="text-muted">Customer Details</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comments</span>
    </li>
@endsection

@section('content')
    @livewire('comments.index', ['modelId' => $customer->id, 'modelType' => App\Models\Customer::class])
@endsection

