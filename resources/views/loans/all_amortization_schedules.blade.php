@extends('layouts.admin')

@section('title', 'Loans')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            All Amortization Schedules
        </a>
    </li>
@endsection

@section('content')
    @livewire('loans.all-amortization-schedules')
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // This more forcefully resets Livewire's loading state
        Livewire.hook('message.processed', (message, component) => {
            // Remove any hanging wire:loading elements
            component.el.querySelectorAll('[wire\\:loading]').forEach(el => {
                // Make sure they're visible - not using display:none which might be getting stuck
                el.style.visibility = 'visible';
                el.style.pointerEvents = 'none'; // Make sure it doesn't block clicks
            });
        });
    });
</script>
@endpush
