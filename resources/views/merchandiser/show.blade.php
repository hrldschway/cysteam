@extends('layouts.admin')

@section('title', 'Show Merchandiser')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Merchandiser Details</span>
    </li>
@endsection

@section('content')
   @livewire('merchandisers.details', ['merchandiserId' => $merchandiser->id])
@endsection