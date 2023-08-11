@extends('layouts.admin')

@section('title', 'Show Sales Return')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salesReturns.index') }}" class="text-primary">Sales Returns</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Sales Return Details</a>
    </li>
@endsection

@section('content')
  @livewire('sales-returns.sales-return-item.sales-return-items', ['salesReturnId' => $salesReturn->id])
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-sales-return').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-sales-return').attr('href');
                    }
                });
            });
        });
    </script>
@endpush