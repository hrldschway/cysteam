@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <span class="text-muted">Overview</span>
</li>
@endsection

@section('content')
    @livewire('item.index')
@endsection
