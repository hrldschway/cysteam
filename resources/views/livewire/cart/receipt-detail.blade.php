<div>
    <div class="d-flex justify-content-between">
        <div class="d-flex align-items-center ml-2 mt-3 no-printme">
            <!-- Back Button -->
            <button onclick="history.back()" class="btn btn-light btn-sm mr-3 d-flex align-items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back
            </button>
            
            <!-- Payment Status -->
            @php
                $cart = $receipt->cart;
                $balance = App\Models\CollectionTransaction::select('balance')->where('source_id', $cart->id)->where('source_type', get_class($cart))->pluck('balance')->first();
                $amount = App\Models\CollectionTransaction::select('amount')->where('source_id', $cart->id)->where('source_type', get_class($cart))->pluck('amount')->first();
            @endphp
            <span class="label label-xl label-secondary label-inline">
                Payment Status: {{ $receipt->payment_type }} 
                @if (($balance == 0 && $receipt->payment_type == App\Enums\ModeOfPayment::CREDIT) || $receipt->payment_type == App\Enums\ModeOfPayment::CASH)
                    <span class="label label-success label-inline ml-2">Fully Paid</span>
                @endif
                @if ($balance != $amount && $balance != 0 && $receipt->payment_type == App\Enums\ModeOfPayment::CREDIT)
                    <span class="label label-warning label-inline ml-2">Partially Paid</span>
                @endif
            </span>
        </div>

        <div class="card-toolbar">
            <div class="dropdown dropdown-inline mb-2">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Adjustment
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                    <ul class="navi navi-hover">
                        @if ($adjustmentRequests->isNotEmpty())
                            <li class="navi-header pb-1">
                                <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                    Completed Adjustment Requests:
                                </span>
                            </li>

                            @foreach ($adjustmentRequests as $adjustmentRequest)
                                <li class="navi-item">
                                    <a wire:click="selectAdjustmentRequest({{ $adjustmentRequest->id }})"
                                        class="navi-link cursor-pointer d-flex justify-content-between 
                                    @if ($selectedAdjustmentRequestId == $adjustmentRequest->id) active @endif">
                                        <span class="navi-text">
                                            {{ $adjustmentRequest->label }}
                                        </span>
                                        <span class="navi-text text-right">
                                            @money($adjustmentRequest->amount ?? 0, 'PHP')
                                        </span>
                                    </a>
                                </li>
                            @endforeach

                            <li class="navi-item">
                                <a wire:click="selectAdjustmentRequest()"
                                    class="navi-link cursor-pointer d-flex justify-content-between 
                                    @if (!$selectedAdjustmentRequestId) active @endif">
                                    <span class="navi-text">
                                        Latest Receipt
                                    </span>
                                </a>
                            </li>
                        @else
                            <li class="navi-item disabled">
                                <span class="navi-link disabled">
                                    No adjustments made.
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="dropdown dropdown-inline mb-2">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Charge Sales Invoice
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Print Charge Sales Invoice:
                            </span>
                        </li>

                        @foreach ($receiptItemPages as $key => $receiptItemPage)
                            @if ($loop->last)
                                <li class="navi-item">
                                    <a href="{{ route('cart.printCartReceipt', ['cart' => $cart->id, 'page' => $receiptItemPage, 'printTotal' => 1]) }}"
                                        class="navi-link" target="_blank">
                                        <span class="navi-icon">
                                            <i class="fas fa-print"></i>
                                        </span>
                                        <span class="navi-text">
                                            Page {{ $receiptItemPage }}
                                        </span>
                                    </a>
                                </li>
                            @else
                                <li class="navi-item">
                                    <a href="{{ route('cart.printCartReceipt', ['cart' => $cart->id, 'page' => $receiptItemPage, 'printTotal' => 0]) }}"
                                        class="navi-link" target="_blank">
                                        <span class="navi-icon">
                                            <i class="fas fa-print"></i>
                                        </span>
                                        <span class="navi-text">
                                            Page {{ $receiptItemPage }}
                                        </span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="dropdown dropdown-inline mb-2">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Select Font
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Available Fonts:
                            </span>
                        </li>

                        @foreach ($availableFonts as $fontId => $fontName)
                            <li class="navi-item">
                                <a wire:click="selectFont('{{ $fontId }}')"
                                    class="navi-link cursor-pointer
                                    @if ($selectedFontId == $fontId) active @endif">
                                    <span class="navi-icon">
                                        <i class="fas fa-font"></i>
                                    </span>
                                    <span class="navi-text">
                                        {{ $fontName }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- <x-font-family /> --}}

            <div class="dropdown dropdown-inline mb-2">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Quick Actions
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Select Action:
                            </span>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('cart.printCartReceipt', $cart->id) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="fas fa-print"></i>
                                </span>
                                <span class="navi-text">
                                    Print Charge Sales Invoice
                                </span>
                            </a>
                        </li>

                        @if ($cart->state != App\Enums\CartState::VOID && auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                            <li class="navi-item">
                                @livewire('reports.void-cart', ['cartId' => $cart->id])
                            </li>
                        @endif

                        @if (
                            $cart->customer &&
                                ($cart->payment_type == App\Enums\ModeOfPayment::CASH ||
                                    $cart->payment_type == App\Enums\ModeOfPayment::CREDIT))
                            <li class="navi-item">
                                @livewire('reports.cash-credit-switch', ['cartId' => $cart->id])
                            </li>
                        @endif

                        @if (empty($cart->si_number) && empty($cart->dr_number))
                            @can('carts_edit')
                                <li class="navi-item">
                                    <a wire:click="$emit('openModal', 'cart.receipt-number-form', {{ json_encode(['cartId' => $cart->id]) }})" class="navi-link cursor-pointer">
                                        <span class="navi-icon">
                                            <i class="fas fa-paperclip"></i>
                                        </span>
                                        <span class="navi-text">
                                            Attach DR No.
                                        </span>
                                    </a>
                                </li>

                                <li class="navi-item">
                                    <a wire:click="$emit('openModal', 'cart.receipt-number-form', {{ json_encode(['cartId' => $cart->id]) }})" class="navi-link cursor-pointer">
                                        <span class="navi-icon">
                                            <i class="fas fa-paperclip"></i>
                                        </span>
                                        <span class="navi-text">
                                            Add SI No.
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @endif

                        @if ($cart->si_number)
                            <li class="navi-item">
                                <a wire:click="$emit('openModal', 'cart.receipt-number-form', {{ json_encode(['cartId' => $cart->id]) }})" class="navi-link cursor-pointer">
                                    <span class="navi-icon">
                                        <i class="fas fa-pen"></i>
                                    </span>
                                    <span class="navi-text">
                                        Update SI No.
                                    </span>
                                </a>
                            </li>
                        @endif

                        @if ($cart->dr_number)
                            <li class="navi-item">
                                <a wire:click="$emit('openModal', 'cart.receipt-number-form', {{ json_encode(['cartId' => $cart->id]) }})" class="navi-link cursor-pointer">
                                    <span class="navi-icon">
                                        <i class="fas fa-pen"></i>
                                    </span>
                                    <span class="navi-text">
                                        Update DR No.
                                    </span>
                                </a>
                            </li>
                        @endif

                        @if (empty($cart->po_number))
                            @can('carts_edit')
                                <li class="navi-item">
                                    <a href="{{ route('cart.addPurchaseOrderNumber', $cart->id) }}" class="navi-link">
                                        <span class="navi-icon">
                                            <i class="fas fa-paperclip"></i>
                                        </span>
                                        <span class="navi-text">
                                            Add PO No.
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @endif

                        @if (empty($cart->ship_to))
                            <li class="navi-item">
                                <a href="{{ route('cart.addShipTo', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-paperclip"></i>
                                    </span>
                                    <span class="navi-text">
                                        Add Ship to
                                    </span>
                                </a>
                            </li>
                        @endif

                        <li class="navi-item">
                            <a wire:click="$emit('openModal', 'cart.notes-and-instructions-form', {{ json_encode(['cartId' => $cart->id]) }})" 
                                class="navi-link cursor-pointer">
                                <span class="navi-icon">
                                    <i class="flaticon2-writing"></i>
                                </span>
                                <span class="navi-text">
                                    {{ $cart->notes_and_instructions ? 'Update' : 'Add' }} Notes & Instructions
                                </span>
                            </a>
                        </li>

                        @if (empty($cart->salesman_id))
                            @can('carts_edit')
                                <li class="navi-item">
                                    <a href="{{ route('cart.attachSalesman', $cart->id) }}" class="navi-link">
                                        <span class="navi-icon">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <span class="navi-text">
                                            Attach Salesman
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @else
                            @can('carts_edit')
                                <li class="navi-item">
                                    <a href="{{ route('cart.detachSalesman', $cart->id) }}" class="navi-link">
                                        <span class="navi-icon">
                                            <i class="fas fa-user-alt-slash"></i>
                                        </span>
                                        <span class="navi-text">
                                            Detach Salesman
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @endif

                        @if ($cart->deliveries->isEmpty())
                            @can('deliveries_create')
                                <li class="navi-item">
                                    <a href="{{ route('deliveries.create', ['cartId' => $cart->id]) }}"
                                        class="navi-link">
                                        <span class="navi-icon">
                                            <i class="fas fa-truck"></i>
                                        </span>
                                        <span class="navi-text">
                                            Create Delivery
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @else
                            @can('deliveries_show')
                                <li class="navi-item">
                                    <a href="{{ route('deliveries.show', $cart->deliveries->first()->id) }}"
                                        class="navi-link">
                                        <span class="navi-icon">
                                            <i class="fas fa-truck"></i>
                                        </span>
                                        <span class="navi-text">
                                            View Delivery
                                        </span>
                                    </a>
                                </li>
                            @endcan
                        @endif

                        @can('carts_show')
                            <li class="navi-item">
                                <a href="{{ route('cart.details', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-writing"></i>
                                    </span>
                                    <span class="navi-text">
                                        Details
                                    </span>
                                </a>
                            </li>
                        @endcan

                        @can('carts_show')
                            <li class="navi-item">
                                <a href="{{ route('reports.splitReceipt', $cart->id) }}" class="navi-link"
                                    target="_blank">
                                    <span class="navi-icon">
                                        <i class="flaticon-file-2"></i>
                                    </span>
                                    <span class="navi-text">
                                        Split Receipts
                                    </span>
                                </a>
                            </li>
                        @endcan

                        @can('carts_export')
                            <li class="navi-item">
                                <a href="{{ route('reports.exportInvoice', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="la la-download"></i>
                                    </span>
                                    <span class="navi-text">
                                        Export
                                    </span>
                                </a>
                            </li>
                        @endcan

                        @can('carts_edit')
                            <li class="navi-item">
                                <a href="{{ route('medias.show', ['carts', $cart->id]) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </span>
                                    <span class="navi-text">
                                        View Documents
                                    </span>
                                </a>
                            </li>
                        @endcan

                        @can('carts_edit')
                            <li class="navi-item">
                                <a href="{{ route('cart.setReceiptDate', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <span class="navi-text">
                                        Set Receipt Date
                                    </span>
                                </a>
                            </li>

                            <li class="navi-item">
                                <a href="{{ route('cart.setExpiration', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <span class="navi-text">
                                        Set Expiration Date
                                    </span>
                                </a>
                            </li>
                        @endcan

                        @can('carts_edit')
                            <li class="navi-item">
                                <a href="{{ route('cart.addRemarks', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-pen-alt"></i>
                                    </span>
                                    <span class="navi-text">
                                        Remarks
                                    </span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>
        </div>
    </div>

    <div class="card-toolbar text-right m-2 offset-md-4 d-flex flex-col justify-content-start">
        <div class="DefaultClass" id="font">
            @include('reports.details.distributor')
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            window.addEventListener('set-font-class', event => {
                if (event.detail.fontId) {
                    document.getElementById('font').className = event.detail.fontId;
                }
            });
        });
    </script>
@endpush
