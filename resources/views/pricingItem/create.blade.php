@extends('layouts.admin')

@section('title', 'Create Pricing Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.show', $pricing->id) }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Pricing Item</a>
    </li>
@endsection

@section('content')
    @livewire('pricing-items.form', ['pricing' => $pricing->id, 'search' => request()->search], 
        key('pricing-items-' . auth()->user()->id))
@endsection
