<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Make Penalty Payment</h3>
                </div>

                <div class="card-body">
                    {{-- Customer --}}
                    <div class="form-group row d-flex align-items-center">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Borrower:</label>
                        <a href="{{ route('borrowers.show', $loan->borrower->id) }}"
                            class="col-md-4 col-form-label d-flex flex-col">
                            @switch(1)
                                @case(config('modules.lending'))
                                    <span class="text-md font-weight-bolder">
                                        {{ $collection->customer->name }}
                                    </span>
                                    @if ($collection->customer->company)
                                        <span class="text-sm text-muted">
                                            {{ $collection->customer->company }}
                                        </span>
                                    @endif
                                @break

                                @case(config('modules.retail'))
                                    <span class="text-md font-weight-bolder">
                                        {{ $collection->customer->name }}
                                    </span>
                                    @if ($collection->customer->company)
                                        <span class="text-sm text-muted">
                                            {{ $collection->customer->company }}
                                        </span>
                                    @endif
                                @break

                                @default
                                    @if (config('modules.distributor_pos'))
                                        <span class="text-md font-weight-bolder">
                                            {{ $collection->customer->company }}
                                        </span>
                                        @if ($collection->customer->extension_name)
                                            <span class="text-sm text-muted">
                                                {{ $collection->customer->extension_name }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-md font-weight-bolder">
                                            {{ $collection->customer->personnel_name }}
                                        </span>
                                        @if ($collection->customer->company)
                                            <span class="text-sm text-muted">
                                                {{ $collection->customer->company }}
                                            </span>
                                        @endif
                                    @endif
                            @endswitch
                        </a>
                    </div>
                    {{-- Customer --}}

                    {{-- Outstanding Balance --}}
                    <div class="form-group row">
                        <label for="balance" class="col-md-4 col-form-label text-md-right">Total Penalty Balance:</label>

                        <span class="col-md-6 col-form-label">
                            @money($collectionTransaction->balance ?? 0, 'PHP')
                        </span>
                    </div>
                    {{-- Outstanding Balance --}}

                    <form wire:submit.prevent="savePayment">
                        @csrf
                        @if (session()->has('message'))
                            <div class="alert alert-danger alert-styled-left alert-dismissible">
                                <div>
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    <span class="text-md">{{ session('message') }}</span>
                                </div>
                            </div>
                        @endif
                        {{-- Penalty Amount --}}
                        <div class="form-group row">
                            <label for="penalty_amount" class="col-md-4 col-form-label text-md-right">
                                Penalty Amount:
                            </label>
                            <div class="col-md-6">
                                <input type="text" wire:model="penalty_amount" id="penalty_amount"
                                    class="form-control text-right" placeholder="Enter penalty amount" autocomplete="off"
                                    autofocus>

                                <div class="w-100 d-flex flex-col align-items-end">
                                    <span class="text-muted text-xs text-right mt-2">
                                        Penalty Balance: @money($totalPenaltyAmount ?? 0, 'PHP')
                                    </span>
    
                                    @error('penalty_amount')
                                        <span class="text-red-500 d-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Penalty Amount --}}

                        {{-- Penalty Vat Amount --}}
                        <div class="form-group row">
                            <label for="penalty_vat_amount" class="col-md-4 col-form-label text-md-right">Penalty Vat Amount:</label>
                            <div class="col-md-6">
                                <input type="text" value="{{ round($penalty_vat_amount, 2) }}" readonly id="penalty_vat_amount" class="form-control text-right"
                                    placeholder="Enter penalty VAT amount" autocomplete="off" autofocus>

                                <div class="w-100 d-flex flex-col align-items-end">
                                    <span class="text-muted text-xs text-right mt-2">
                                        Penalty Balance: @money($totalPenaltyAmount * (float)$loan->vat_percentage, 'PHP')
                                    </span>
    
                                    @error('penalty_vat_amount')
                                        <span class="text-red-500 d-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Penalty Vat Amount --}}

                        {{-- Date --}}
                        <div class="form-group row">
                            <label for="paymentDate" class="col-md-4 col-form-label text-md-right">
                                Payment Date:
                            </label>

                            <div class="col-md-6">
                                <div wire:ignore class="input-group date">
                                    <input id="paymentDate" type="text" class="form-control datepicker field"
                                        name="date" readonly placeholder="Select date" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('payment.date')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Date --}}

                        {{-- Payment Type --}}
                        <div class="form-group row">
                            <label for="payment_type" class="col-md-4 col-form-label text-md-right">Payment
                                Type:</label>
                            <div class="col-md-6 radio-inline">
                                @foreach ($paymentTypes as $paymentType)
                                    <label class="radio">
                                        <input wire:model="payment.payment_type" type="radio" id="payment_type"
                                            value="{{ $paymentType }}" />
                                        <span></span>
                                        {{ $paymentType }}
                                    </label>
                                @endforeach
                            </div>

                            <div class="col-md-6 offset-md-4">
                                @error('payment.payment_type')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Payment Type --}}

                        {{-- Bank --}}
                        <div class="form-group row">
                            <label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.bank" type="text" id="bank" class="form-control"
                                    placeholder="Bank" autocomplete="off" autofocus>

                                @error('payment.bank')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Bank --}}

                        {{-- Check Number --}}
                        <div class="form-group row">
                            <label for="check_number" class="col-md-4 col-form-label text-md-right">Check
                                Number:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.check_number" type="text" id="check_number"
                                    class="form-control" placeholder="Check Number" autocomplete="off" autofocus>

                                @error('payment.check_number')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Check Number --}}

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button wire:click.prevent="savePayment" class="btn btn-primary py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="savePayment">
                                    <div class="d-flex align-items-center">
                                        <span wire:loading wire:target="savePayment" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                        <span wire:loading wire:target="savePayment">Creating...</span>
                                    </div>
                                    <span wire:loading.remove wire:target="savePayment">Create Payment</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
		<div class="col-md-4">
			<div class="card card-custom">
                <!--begin::Body-->
                <div class="card-body">
                    <!--begin::Section-->
                    <div class="d-flex align-items-center">
                        <!--begin::Info-->
                        <div class="d-flex flex-column mr-auto">
                            <!--begin: Title-->
                            <a href="{{ route('loans.show', [$loan->id]) }}" target="_blank" class="card-title text-hover-primary font-weight-bolder font-size-h5 text-dark mb-1">{{ $loan->loan_number }}</a>
                            <span class="text-muted font-weight-bold">Loan Number</span>
                        </div>
                        <!--end::Info-->
                        
                    </div>
                    <div class="d-flex flex-col mt-10">
                        <div class="mr-12 mb-4">
                            <span class="text-muted mb-4">Penalty Amount</span>
                            <div class="font-weight-bolder font-size-h5 pt-1">@money($totalPenaltyAmount, 'PHP')</div>
                        </div>
                        <div class="mr-12 mb-4">
                            <span class="text-muted mb-4">Penalty VAT Amount</span>
                            <div class="font-weight-bolder font-size-h5 pt-1">@money($totalPenaltyVatAmount, 'PHP')</div>
                        </div>
                    </div>
                    <!--end::Blog-->
                </div>
                <!--end::Body-->
            </div>
		</div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderDatePicker();

        // window.addEventListener('render-datepicker', event => {
        //     renderDatePicker();
        // });
    });

    function renderDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        $('#paymentDate').on('change', function(e) {
            @this.set('payment.date', e.target.value);
        });
    }
</script>
