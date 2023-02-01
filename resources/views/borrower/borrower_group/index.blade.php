@extends('layouts.admin')

@section('title', 'Borrower Group')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="text-muted">Overview</a>
  </li>
@endsection

@section('content')
    @livewire('borrower-groups.borrower-group-index')
@endsection
