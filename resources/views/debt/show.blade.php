@extends('layouts.admin')

@section('title', 'Show Debt')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('debts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Debt Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        @livewire('debts.debt-items.debt-items', ['debtId' => $debt->id])
    </div>
</div>
@endsection