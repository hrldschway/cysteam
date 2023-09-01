@extends('layouts.admin')

@section('title', 'Cash Flow')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <span class="text-muted">Overview</span>
  </li>
@endsection

@section('content')
    @livewire('accounting.cash-flow.index')
@endsection