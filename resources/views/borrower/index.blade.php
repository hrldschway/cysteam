@extends('layouts.admin')

@section('title', 'Borrower')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('borrowers.index')
@endsection
