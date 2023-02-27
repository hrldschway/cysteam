@extends('layouts.admin')

@section('title', 'Borrower')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">
            Borrowers
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Import
        </span>
    </li>
@endsection

@section('content')
    @livewire('borrowers.import')
@endsection
