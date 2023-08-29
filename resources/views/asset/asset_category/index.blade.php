@extends('layouts.admin')

@section('title', 'Asset Categories')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
  </li>
  <li class="breadcrumb-item">
      <span class="text-muted">Asset Categories</span>
  </li>
@endsection

@section('content')
    @livewire('assets.categories.index')
@endsection