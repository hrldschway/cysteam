@extends('layouts.admin')

@section('title', 'Create Disbursement')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('disbursements.index') }}" class="text-muted">Overview</a>
</li>
<li class="breadcrumb-item active">
    Create Disbursement
</li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    .content-wrapper {
        background: transparent !important;
    }
    
    .main-content {
        background: transparent !important;
        padding: 2rem 0;
    }
    
    /* Modern Card Design */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }
    
    .card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }
    
    /* Modern Form Controls */
    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.2s ease;
        background: #fff;
    }
    
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        background: #fff;
        transition: all 0.2s ease;
    }
    
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Modern Buttons */
    .btn {
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        border: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        box-shadow: 0 4px 14px 0 rgba(59, 130, 246, 0.3);
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px 0 rgba(59, 130, 246, 0.4);
    }
    
    .btn-outline-secondary {
        border: 2px solid #e2e8f0;
        color: #64748b;
        background: white;
    }
    
    .btn-outline-secondary:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #475569;
    }
    
    /* Modern Alert Design */
    .alert {
        border: none;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        backdrop-filter: blur(10px);
    }
    
    .alert-success {
        background: rgba(34, 197, 94, 0.1);
        color: #15803d;
        border-left: 4px solid #22c55e;
    }
    
    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-left: 4px solid #ef4444;
    }
    
    .alert-info {
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
        border-left: 4px solid #3b82f6;
    }
    
    /* Modern Card Headers */
    .card-header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
        border: none;
        border-radius: 16px 16px 0 0 !important;
        padding: 20px 24px;
        color: white;
    }
    
    .card-header h6 {
        margin: 0;
        font-weight: 600;
        font-size: 16px;
    }
    
    .card-body {
        padding: 24px;
    }
    
    /* Partner Search Improvements */
    .partner-search-container {
        position: relative;
    }
    
    .search-results-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1050;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        max-height: 300px;
        overflow-y: auto;
        margin-top: 4px;
    }
    
    .dropdown-item-custom {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .dropdown-item-custom:hover {
        background: #f8fafc;
        transform: translateX(4px);
    }
    
    .dropdown-item-custom:last-child {
        border-bottom: none;
    }
    
    /* Transaction Cards */
    .transaction-item {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.2s ease;
        background: white;
    }
    
    .transaction-item:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }
    
    .transaction-item.selected {
        border-color: #22c55e;
        background: rgba(34, 197, 94, 0.05);
    }
    
    /* Partner Details Card */
    .partner-details-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
    }
    
    /* Input Groups */
    .input-group {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .input-group-text {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        border-right: none;
        color: #64748b;
        font-weight: 600;
    }
    
    .input-group .form-control {
        border-left: none;
    }
    
    /* Labels */
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    /* Page Header */
    .page-header {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive */
    @media (max-width: 767.98px) {
        .card-body {
            padding: 16px;
        }
        
        .btn {
            padding: 10px 20px;
            font-size: 13px;
        }
    }
    
    /* Fix for existing issues */
    * {
        clip-path: none !important;
        -webkit-clip-path: none !important;
    }
    
    *::before,
    *::after {
        content: none !important;
        display: none !important;
    }
    
    .btn::before,
    .btn::after,
    .form-control::before,
    .form-control::after,
    .card::before,
    .card::after,
    .alert::before,
    .alert::after {
        display: initial !important;
        content: initial !important;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @livewire('disbursement.create-disbursement')
    </div>
</div>
@endsection

@push('scripts')
{{-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> --}}
<script src="{{ asset('js/disbursement-enhanced.js') }}"></script>
<script>
    // Additional Livewire event listeners for disbursement
    document.addEventListener('livewire:load', function () {
        console.log('Livewire loaded for disbursement');
    });
    
    window.addEventListener('partnerSelected', event => {
        console.log('Partner selected event:', event.detail);
    });
</script>
@endpush