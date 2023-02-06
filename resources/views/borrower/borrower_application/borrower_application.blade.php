@extends('layouts.admin')

@section('title', 'Borrower Application')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <span class="text-muted">Overview</span>
  </li>
@endsection

@section('content')
    @livewire('borrower-application.index')
@endsection