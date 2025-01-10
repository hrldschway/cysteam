<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Subscription Payment Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if($subscriptionPayment->payment_status == App\Enums\ClientPaymentStatus::FOR_APPROVAL && auth()->user()->hasAnyRole(['Super Admin']))
                    <span wire:click="reject({{ $subscriptionPayment->id }})" 
                        class="label label-danger text-uppercase label-inline font-weight-bolder cursor-pointer mr-2">
                        <i class="la la-close text-white text-sm mr-1"></i>
                        REJECT
                    </span>
                    <span wire:click="approve({{ $subscriptionPayment->id }})" 
                        class="label label-primary text-uppercase label-inline font-weight-bolder cursor-pointer">
                        <i class="la la-check-double text-sm text-white mr-1"></i>
                        APPROVE
                    </span>
                @endif
                @if($subscriptionPayment->payment_status == App\Enums\ClientPaymentStatus::APPROVED)
                    <span class="label label-light-success text-uppercase label-inline mr-2">
                        <i class="la la-check-double text-success mr-1"></i>
                        {{ $subscriptionPayment->payment_status }}
                    </span>
                @endif
                @if($subscriptionPayment->payment_status == App\Enums\ClientPaymentStatus::REJECTED && auth()->user()->hasAnyRole(['Super Admin']))
                    <span wire:click="approve({{ $subscriptionPayment->id }})" class="label label-primary text-uppercase label-inline font-weight-bolder cursor-pointer">
                        <i class="la la-check-double text-white mr-1"></i>
                        APPROVE
                    </span>
                @endif
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <table
                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted">Due Date</span>
                            </td>
                            <td>
                                {{ date('F j, Y', strtotime($subscriptionPayment->due_date)) }}
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted">Amount</span>
                            </td>
                            <td>
                                @money(2500, 'PHP')
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted">Payment Status</span>
                            </td>
                            <td>
                                @switch($subscriptionPayment->payment_status)
                                    @case(App\Enums\ClientPaymentStatus::PENDING)
                                        <span class="label label-light-warning text-uppercase label-inline mr-2">
                                            {{ $subscriptionPayment->payment_status }}
                                        </span>
                                        @break
                                    @case(App\Enums\ClientPaymentStatus::FOR_APPROVAL)
                                        <span class="label label-light-primary text-uppercase label-inline mr-2">
                                            {{ $subscriptionPayment->payment_status }}
                                        </span>
                                        @break
                                    @case(App\Enums\ClientPaymentStatus::APPROVED)
                                        <span class="label label-light-success text-uppercase label-inline mr-2">
                                            {{ $subscriptionPayment->payment_status }}
                                        </span>
                                        @break
                                    @case(App\Enums\ClientPaymentStatus::REJECTED)
                                        <span class="label label-light-danger text-uppercase label-inline mr-2">
                                            {{ $subscriptionPayment->payment_status }}
                                        </span>
                                        @break
                                @endswitch
                            </td>
                        </tr>
                        <tr>
                            <td class="align-top" style="width: 25%;">
                                <span class="text-muted">Payment Method</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img wire:click="$emit('openModal', 'subscription-payments.payment-method', {{ json_encode(['paymentMethod' => 'GCash']) }})" 
                                        src="https://ucarecdn.com/5997fffd-8243-40d7-9f78-ec70edf462a6/" alt="Gcash logo." class="h-50px mr-5 rounded-md cursor-pointer">
                                    <img wire:click="$emit('openModal', 'subscription-payments.payment-method', {{ json_encode(['paymentMethod' => 'Maya']) }})" 
                                        src="https://ucarecdn.com/7074e000-1a64-47c1-98bb-2d767e938222/" alt="Maya logo." class="h-50px mr-5 rounded-md cursor-pointer">
                                    <img wire:click="$emit('openModal', 'subscription-payments.payment-method', {{ json_encode(['paymentMethod' => 'UnionBank']) }})" 
                                        src="https://ucarecdn.com/ba148333-2add-4536-a99f-dedf56f946c1/" alt="UnionBank logo." class="h-50px mr-5 rounded-md cursor-pointer">
                                    <img wire:click="$emit('openModal', 'subscription-payments.payment-method', {{ json_encode(['paymentMethod' => 'Chinabank']) }})" 
                                        src="https://ucarecdn.com/09cf6bbc-b1ba-4938-ab4e-ab5a3b8e65a7/" alt="Chinabank logo." class="h-50px rounded-md cursor-pointer" style="border: 1px solid #ddd">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Proof of Payment
                </h3>
            </div>
            <div class="card-toolbar">
                @if($subscriptionPayment->payment_status != App\Enums\ClientPaymentStatus::APPROVED)
                    @livewire(
                        'uploads.upload-url',
                        [
                            'model' => $subscriptionPayment,
                            'parentLivewireComponent' => 'subscription-payments.details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('proof-of-payment-' . $subscriptionPayment->id),
                    )
                @endif
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <table
                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        @if($subscriptionPayment->proof_of_payment != null)
                            <tr>
                                <td class="align-top" style="width: 25%;">
                                    <span class="text-muted">Photo Uploader</span>
                                </td>
                                <td>
                                    {{ $subscriptionPayment->user->name }}
                                </td>
                            </tr>
                            <tr>
                                <td class="align-top" style="width: 25%;">
                                    <span class="text-muted">Payment Date</span>
                                </td>
                                <td>
                                    {{ date('F j, Y', strtotime($subscriptionPayment->payment_date)) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="align-top" style="width: 25%;">
                                    <span class="text-muted">Proof of Payment Photo</span>
                                </td>
                                <td>
                                    <a href="{{ $subscriptionPayment->proof_of_payment }}" target="_blank">
                                        <img src="{{ $subscriptionPayment->proof_of_payment }}" 
                                            alt="Proof of payment image." class="h-200px">
                                    </a>
                                </td>
                            </tr>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    <span class="text-lg text-dark mt-5">There is no payment created yet.</span>
                                </div>
                            </div>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
