@extends('layouts.admin')

@section('title', 'Savings Accounts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">
        <a href="#" class="text-dark">Savings Accounts</a>
    </li>
@endsection

@section('content')
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            <span class="d-block text-dark font-weight-bolder">Savings Accounts Management</span>
                            <span class="d-block text-muted mt-2 font-size-sm">View and manage customer savings accounts</span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-primary font-weight-bold" onclick="Livewire.emit('openSavingsAccountModal')">
                            <i class="flaticon-add icon-md"></i>
                            New Savings Account
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Pass null as borrowerId to view all accounts -->
                    @livewire('savings-accounts.savings-account-index', ['borrowerId' => null])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show confirmation for sensitive operations
        document.addEventListener('show-confirmation', event => {
            Swal.fire({
                title: 'Are you sure?',
                text: event.detail.message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit(event.detail.callback, event.detail.id);
                }
            });
        });
        
        // Format currency values
        function formatCurrency() {
            document.querySelectorAll('.currency-format').forEach(el => {
                const value = parseFloat(el.textContent.replace(/[^\d.-]/g, ''));
                if (!isNaN(value)) {
                    el.textContent = new Intl.NumberFormat('en-PH', {
                        style: 'currency',
                        currency: 'PHP'
                    }).format(value);
                }
            });
        }
        
        // Initial formatting
        formatCurrency();
        
        // Set up observer for Livewire updates
        const observer = new MutationObserver(formatCurrency);
        observer.observe(document.body, { childList: true, subtree: true });
    });
</script>
@endpush
