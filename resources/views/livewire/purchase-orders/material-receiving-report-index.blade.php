<div>
    <div class="w-100 d-flex justify-content-between">
        <!-- Batch Tabs -->
        <div class="no-printme mb-3">
            <nav aria-label="Batch selection">
                <ul class="nav nav-tabs nav-tabs-line nav-tabs-line-2x nav-tabs-line-primary" role="tablist">
                    @foreach ($batchNumbers as $index => $batchNumber)
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $batchNumber == $selectedBatchNumber ? 'active' : '' }}" href="#"
                                role="tab" tabindex="{{ $batchNumber == $selectedBatchNumber ? '0' : '-1' }}"
                                aria-selected="{{ $batchNumber == $selectedBatchNumber ? 'true' : 'false' }}"
                                aria-label="Select batch {{ $batchNumber ?? 1 }}"
                                wire:click.prevent="selectBatchNumber('{{ $batchNumber }}')">
                                <span class="nav-text font-weight-bold">
                                    Batch {{ $batchNumber ?? 1 }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="d-flex align-items-center">
            <x-font-family />
        </div>
    </div>

    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <div class="d-flex flex-column align-items-center justify-content-start">
                    <div class="w-100 d-flex justify-content-center mb-3">
                        @if ($companyLogo)
                            <img src="{{ $companyLogo->content }}" alt="Company Logo" class="img-fluid"
                                style="height: 100px; width: auto; max-width: 200px;">
                        @endif
                    </div>
                    <h1 class="text-dark mt-5 font-weight-bolder">
                        Material Receiving Report
                    </h1>
                    <div class="w-100 border border-dark p-3 d-flex mt-4">
                        <div class="d-flex flex-column mr-4" style="width: 65%;">
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    Supplier ID:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ $purchaseOrder->supplier_id }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    Supplier:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ object_get($purchaseOrder->supplier, 'name') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    TIN Number:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ object_get($purchaseOrder->supplier, 'tin') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    Terms:
                                </span>
                                <button wire:click="showTermsForm()"
                                    class="btn btn-link p-0 text-left text-primary text-sm">
                                    {{ $purchaseOrder->terms ?? object_get($purchaseOrder->supplier, 'terms') }}
                                </button>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    Receiving Warehouse:
                                </span>
                                <span class="text-sm text-muted"></span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 140px;">
                                    Due Date:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ $purchaseOrder->due_date_at ? Carbon\Carbon::parse($purchaseOrder->due_date_at)->format('F j, Y') : null }}
                                </span>
                            </div>
                            @if ($purchaseOrder->transaction_number_type)
                                <div class="d-flex mb-2">
                                    <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                        {{ $purchaseOrder->transaction_number_type }} Number:
                                    </span>
                                    <span class="text-md text-default">
                                        {{ $purchaseOrder->transaction_number }}
                                    </span>
                                </div>
                                <div class="d-flex mb-2">
                                    <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                        {{ $purchaseOrder->transaction_number_type }} Date:
                                    </span>
                                    <span class="text-md text-default">
                                        {{ $purchaseOrder->transaction_number_date->format('F j, Y') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex flex-column" style="width: 35%;">
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 100px;">
                                    MRR Number:
                                </span>
                                @if ($mrrNumber)
                                    <button wire:click="showMRRNumberForm('update')"
                                        class="btn btn-link p-0 text-left text-primary text-sm">
                                        {{ $mrrNumber }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary"
                                        wire:click="showMRRNumberForm('create')" aria-label="Edit MRR Number">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 100px;">
                                    MRR Date:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ date('F j, Y') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 100px;">
                                    Batch Number:
                                </span>
                                <button wire:click="showBatchNumberForm()"
                                    class="btn btn-link p-0 text-left text-primary text-sm">
                                    {{ $selectedBatchNumber }}
                                </button>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 100px;">
                                    Invoice Date:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ object_get($payableTransaction, 'invoice_date') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 100px;">
                                    Invoice Number:
                                </span>
                                <span class="text-sm text-muted">
                                    {{ object_get($payableTransaction, 'invoice_number') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 80px;">
                                    Bank:
                                </span>
                                @if ($bankName)
                                    <button wire:click="showBankForm('update')"
                                        class="btn btn-link p-0 text-left text-primary text-sm">
                                        {{ $bankName }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary" wire:click="showBankForm('create')"
                                        aria-label="Edit Bank Name">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-sm font-weight-bold text-dark mr-3" style="min-width: 80px;">
                                    Check No:
                                </span>
                                @if ($checkNumber)
                                    <button wire:click="showCheckNumberForm('update')"
                                        class="btn btn-link p-0 text-left text-primary text-sm">
                                        {{ $checkNumber }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary"
                                        wire:click="showCheckNumberForm('create')" aria-label="Edit Check Number">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="border border-dark mt-4 w-100" style="min-height: 400px;">
                        <table class="table table-bordered mb-0 w-100">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-dark text-left font-weight-bold" style="width: 8%;">QTY</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 8%;">UOM</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 30%;">Item
                                        Description</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 12%;">Unit Cost
                                    </th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 12%;">Total</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 12%;">Received
                                        Date</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 8%;">PR#</th>
                                    <th class="border-dark text-center font-weight-bold" style="width: 10%;">PO#</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($receiptEntryInventories as $receiptEntryInventory)
                                    <tr>
                                        <td class="border-dark text-left">
                                            {{ $receiptEntryInventory->quantity }}
                                        </td>
                                        <td class="border-dark text-center">
                                            {{ App\Enums\UnitOfMeasurement::PIECE }}
                                        </td>
                                        <td class="border-dark text-left">
                                            {{ $receiptEntryInventory->item->name }}
                                        </td>
                                        <td class="border-dark text-right">
                                            @money($receiptEntryInventory->purchase_price ?? 0, 'PHP')
                                        </td>
                                        <td class="border-dark text-right">
                                            @money($receiptEntryInventory->total_amount ?? 0, 'PHP')
                                        </td>
                                        <td class="border-dark text-center">
                                            {{ $receiptEntryInventory->received_at ? $receiptEntryInventory->received_at->format('M j, Y') : 'N/A' }}
                                        </td>
                                        <td class="border-dark text-center">
                                            {{ $purchaseOrder->purchase_request_id }}
                                        </td>
                                        <td class="border-dark text-center">
                                            {{ $purchaseOrder->purchase_order_no }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="w-100 d-flex align-items-start mt-4">
                        <div class="d-flex flex-column mr-5" style="width: 60%;">
                            <div class="d-flex mb-3">
                                <span class="text-sm font-weight-bold text-dark mt-2 mr-3" style="min-width: 100px;">
                                    End User
                                </span>
                                <div class="form-group flex-grow-1">
                                    <input wire:model="endUser" type="text"
                                        class="form-control form-control-sm border-0 rounded-0 bg-light"
                                        placeholder="Enter end user name" aria-label="End User">
                                </div>
                            </div>
                            <div class="d-flex">
                                <span class="text-sm font-weight-bold text-dark mt-2 mr-3" style="min-width: 100px;">
                                    Remarks
                                </span>
                                <div class="form-group flex-grow-1">
                                    <input wire:model="remarks" type="text"
                                        class="form-control form-control-sm border-0 rounded-0 bg-light"
                                        placeholder="Enter remarks" aria-label="Remarks">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="h6 text-dark font-weight-bold mr-3">
                                VAT:
                            </span>
                            <div class="d-flex flex-column text-right" style="min-width: 150px;">
                                <span class="text-sm text-muted font-weight-bold">
                                    @money($receiptEntryInventoryWithoutVatAmount, 'PHP')
                                </span>
                                <span class="text-sm text-muted font-weight-bold border-bottom border-dark">
                                    @money($receiptEntryInventoryVatAmount, 'PHP')
                                </span>
                                <span class="text-sm text-dark font-weight-bold">
                                    @money($receiptEntryInventoryTotalAmount, 'PHP')
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-between mt-4 border border-dark p-3">
                        @foreach ($signatoryTitles as $signatoryTitle)
                            <div class="d-flex flex-column align-items-center" style="width: 200px;">
                                <div class="text-center w-100 border-bottom border-dark pb-1"
                                    style="min-height: 30px;">
                                    <input wire:model="{{ Str::camel(Str::replace(' ', '', $signatoryTitle)) }}"
                                        type="text"
                                        class="form-control form-control-sm border-0 bg-transparent text-center"
                                        placeholder="Enter name" aria-label="{{ $signatoryTitle }}">
                                </div>
                                <span class="text-dark text-sm font-weight-bold mt-2">
                                    {{ $signatoryTitle }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="w-100 d-flex mt-3">
                        <span class="text-sm text-dark font-weight-bold mr-2">
                            Print Date & Time:
                        </span>
                        <span class="text-sm text-muted">
                            {{ $currentDateAndTime }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <button wire:click="printReport" type="button" 
                class="btn btn-primary font-weight-bold float-right mr-2"
                wire:loading.attr="disabled"
                wire:target="printReport">
                <span wire:loading.remove wire:target="printReport">
                    <i class="icon-xl la la-receipt"></i> Print
                </span>
                <span wire:loading wire:target="printReport">
                    <i class="la la-spinner la-spin"></i> Generating...
                </span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // Loading state management
        document.addEventListener('livewire:load', function() {
            // Add loading states for buttons
            Livewire.hook('element.updating', (el, component) => {
                if (el.tagName === 'BUTTON') {
                    el.classList.add('loading');
                    el.disabled = true;
                    const originalText = el.innerHTML;
                    el.setAttribute('data-original-text', originalText);
                    if (el.querySelector('i')) {
                        el.innerHTML = '<i class="la la-spinner la-spin"></i> Loading...';
                    } else {
                        el.innerHTML = 'Loading...';
                    }
                }
            });

            Livewire.hook('element.updated', (el, component) => {
                if (el.tagName === 'BUTTON' && el.classList.contains('loading')) {
                    el.classList.remove('loading');
                    el.disabled = false;
                    const originalText = el.getAttribute('data-original-text');
                    if (originalText) {
                        el.innerHTML = originalText;
                        el.removeAttribute('data-original-text');
                    }
                }
            });

            // Form validation
            const inputs = document.querySelectorAll('input[wire\\:model]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('is-invalid');
                        showValidationError(this, 'This field is required');
                    } else {
                        this.classList.remove('is-invalid');
                        removeValidationError(this);
                    }
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid') && this.value.trim()) {
                        this.classList.remove('is-invalid');
                        removeValidationError(this);
                    }
                });
            });
        });

        function showValidationError(element, message) {
            removeValidationError(element);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            errorDiv.textContent = message;
            element.parentNode.appendChild(errorDiv);
        }

        function removeValidationError(element) {
            const errorDiv = element.parentNode.querySelector('.invalid-feedback');
            if (errorDiv) {
                errorDiv.remove();
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            // Tab navigation for batch tabs
            if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
                const activeBatchTab = document.querySelector('.nav-tabs .nav-link.active');
                if (activeBatchTab && document.activeElement === activeBatchTab) {
                    e.preventDefault();
                    const tabs = Array.from(document.querySelectorAll('.nav-tabs .nav-link'));
                    const currentIndex = tabs.indexOf(activeBatchTab);
                    let nextIndex;

                    if (e.key === 'ArrowRight') {
                        nextIndex = (currentIndex + 1) % tabs.length;
                    } else {
                        nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
                    }

                    tabs[nextIndex].focus();
                    tabs[nextIndex].click();
                }
            }
        });

        // Handle print window opening
        window.addEventListener('open-print-window', event => {
            window.open(event.detail.url, '_blank');
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Custom styling for batch tabs */
        .nav-tabs .nav-link {
            border-radius: 0.375rem 0.375rem 0 0;
            transition: all 0.2s ease-in-out;
        }

        .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            background-color: #f8f9fa;
        }

        .nav-tabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            font-weight: 600;
        }

        .nav-tabs {
            border-bottom: 1px solid #dee2e6;
        }

        /* Responsive design improvements */
        @media (max-width: 768px) {
            .w-100.d-flex {
                flex-direction: column !important;
            }

            .mr-4,
            .mr-5 {
                margin-right: 0 !important;
                margin-bottom: 1rem;
            }

            .table-responsive {
                font-size: 0.8rem;
            }
        }

        /* Print media query */
        @media print {
            .no-printme {
                display: none !important;
            }

            .table {
                page-break-inside: avoid;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            body {
                font-size: 12px;
            }
        }

        /* Table improvements */
        .table-bordered td,
        .table-bordered th {
            border: 1px solid #000 !important;
        }

        .border-dark {
            border-color: #000 !important;
        }

        /* Form improvements */
        .form-control-sm {
            padding: 0.25rem 0.5rem;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }
    </style>
@endpush
