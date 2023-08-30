@extends('layouts.admin')

@section('title', 'Show Asset')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Asset Details</span>
    </li>
@endsection

@section('content')
    @livewire('assets.details', ['assetId' => $asset->id])
@endsection
