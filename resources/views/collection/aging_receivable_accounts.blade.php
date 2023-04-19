@extends('layouts.admin')

@section('title', 'Aging Receivable Accounts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Aging Receivable Accounts</span>
    </li>
@endsection

@section('content')
    @livewire('collection.aging-receivable-accounts', ['from' => request()->from, 'to' => request()->to])
@endsection