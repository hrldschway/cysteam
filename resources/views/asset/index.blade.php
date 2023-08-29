@extends('layouts.admin')

@section('title', 'Assets')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <span class="text-muted">Overview</span>
  </li>
@endsection

@section('content')
    @livewire('assets.index')
@endsection