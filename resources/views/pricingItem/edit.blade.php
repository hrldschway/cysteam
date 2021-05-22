@extends('layouts.admin')

@section('title', 'Edit Pricing Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.index') }}" class="text-primary">Pricings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.show', $pricing->id) }}" class="text-primary">Pricing Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Pricing Item</a>
    </li>
@endsection

@section('content')
    @livewire('pricing-items.form', [
        'pricing' => $pricing->id, 
        'pricingItem' => $pricingItem->id, 
        'search' => request()->search], 
        key('pricing-items-' . auth()->user()->id))
@endsection
