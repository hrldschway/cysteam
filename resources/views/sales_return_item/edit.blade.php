@extends('layouts.admin')

@section('title', 'Add Sales Return Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salesReturns.index') }}" class="text-primary">Sales Returns</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salesReturns.show', $salesReturn->id) }}" class="text-primary">Sales Return Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Sales Return Item</a>
    </li>
@endsection

@section('content')

@livewire('sales-return-items.form', ['salesReturnId' => $salesReturn->id, 'salesReturnItemId' => $salesReturnItem->id], key($user->id))

@endsection
