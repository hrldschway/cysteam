@extends('layouts.admin')

@section('title', 'Borrower Comments')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $borrower->id) }}" class="text-muted">
            {{ $borrower->name ?? $borrower->company }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comments</span>
    </li>
@endsection

@section('content')
    @livewire('comments.index', ['modelId' => $borrower->id, 'modelType' => App\Models\Borrower::class])
@endsection