@extends('layouts.admin_nobread')

@section('title', "Receipt's Details")

@section('content')
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex flex-col justify-content-start">
        <div class="card-toolbar">
            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Select Font Family</a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 200px">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select Font:</span>
                        </li>
                        <li class="navi-item">
                            <button onclick="defaultFont();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Default Font</span>
                            </button>
                        </li>
                        <li class="navi-item">
                            <button onclick="fontSans();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Sans-serif</span>
                            </button>
                        </li>
                        <li class="navi-item">
                            <button onclick="fontCenturyGothic();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Century Gothic</span>
                            </button>
                        </li>
                        <li class="navi-item">
                            <button onclick="fontTimes();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Time New Roman</span>
                            </button>
                        </li>
                        <li class="navi-item">
                            <button onclick="fontCalibri();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Calibri</span>
                            </button>
                        </li>
                        <li class="navi-item">
                            <button onclick="fontCourier();" class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Courier</span>
                            </button>
                        </li>
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>
            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Quick Actions</a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select Action:</span>
                        </li>
                        @if (empty($cart->si_number) && empty($cart->dr_number))
                            <li class="navi-item">
                                <a href="{{ route('cart.addDeliveryReceiptNumber', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-paperclip"></i>
                                    </span>
                                    <span class="navi-text">Attach DR No.</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="{{ route('cart.addSalesInvoice', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-paperclip"></i>
                                    </span>
                                    <span class="navi-text">Add SI No.</span>
                                </a>
                            </li>
                        @endif

                        @if (empty($cart->po_number))
                            <li class="navi-item">
                                <a href="{{ route('cart.addPurchaseOrderNumber', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-paperclip"></i>
                                    </span>
                                    <span class="navi-text">Add PO No.</span>
                                </a>
                            </li>
                        @endif

                        @if (empty($cart->salesman_id))
                            <li class="navi-item">
                                <a href="{{ route('cart.attachSalesman', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <span class="navi-text">Attach Salesman</span>
                                </a>
                            </li>
                        @else
                            <li class="navi-item">
                                <a href="{{ route('cart.detachSalesman', $cart->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-user-alt-slash"></i>
                                    </span>
                                    <span class="navi-text">Detach Salesman</span>
                                </a>
                            </li>
                        @endif

                        @if ($cart->deliveries->isEmpty())
                            <li class="navi-item">
                                <a href="{{ route('deliveries.create', ['cartId' => $cart->id]) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-truck"></i>
                                    </span>
                                    <span class="navi-text">Create Delivery</span>
                                </a>
                            </li>
                        @else
                            <li class="navi-item">
                                <a href="{{ route('deliveries.show', $cart->deliveries->first()->id) }}" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="fas fa-truck"></i>
                                    </span>
                                    <span class="navi-text">View Delivery</span>
                                </a>
                            </li>
                        @endif

                        <li class="navi-item">
                            <a href="{{ route('cart.details', $cart->id) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="flaticon2-writing"></i>
                                </span>
                                <span class="navi-text">Details</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('reports.exportInvoice', $cart->id) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-download"></i>
                                </span>
                                <span class="navi-text">Export</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('medias.show', ['carts', $cart->id]) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="fas fa-folder-open"></i>
                                </span>
                                <span class="navi-text">View Documents</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('cart.setReceiptDate', $cart->id) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <span class="navi-text">Set Receipt Date</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('cart.addRemarks', $cart->id) }}" class="navi-link">
                                <span class="navi-icon">
                                    <i class="fas fa-pen-alt"></i>
                                </span>
                                <span class="navi-text">Remarks</span>
                            </a>
                        </li>
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>
        </div>
        <div class="DefaultClass" id="font"> 
            @include('reports.details.distributor')
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function defaultFont() 
        {
            document.getElementById('font').className = "DefaultClass";
        }

        function fontSans() 
        {
            document.getElementById('font').className = "fontSans";
        }

        function fontCenturyGothic() 
        {
            document.getElementById('font').className = "fontCenturyGothic";
        }

        function fontTimes() 
        {
            document.getElementById('font').className = "fontTimes";
        }

        function fontCalibri() 
        {
            document.getElementById('font').className = "fontCalibri";
        }

        function fontCourier() 
        {
            document.getElementById('font').className = "fontCourier";
        }
    </script>
@endpush
