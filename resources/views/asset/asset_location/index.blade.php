@extends('layouts.admin')

@section('title', 'Asset Locations')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
</li>
<li class="breadcrumb-item">
    <span class="text-muted">Asset Locations</span>
</li>
@endsection

@section('content')
    @livewire('assets.locations.index')
@endsection