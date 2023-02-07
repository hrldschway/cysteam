@extends('layouts.admin')

@section('title', 'Borrower Group')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <span class="text-muted">Overview</span>
  </li>
@endsection

@section('content')
    @livewire('borrower-groups.borrower-group-index')
@endsection
