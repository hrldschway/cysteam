<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Booking Cart</span>
        </h3>
    </div>
    <!--end::Header-->

    <!--begin::Body-->
    <div class="card-body p-0">
        <div wire:ignore class="p-5">
            <div class="form-group d-flex flex-row justify-content-center">
                @if ($booking->dr_number || $booking->si_number)
                    <select wire:model="selectedReceiptType" class="form-control col-md-10" disabled>
                        <option value="">Select Receipt Type</option>
                        @foreach ($receiptTypes as $receiptType)
                            <option value="{{ $receiptType }}">
                                {{ $receiptType }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <select wire:model="selectedReceiptType" class="form-control col-md-10">
                        <option value="" selected>Select Receipt Type</option>
                        @foreach ($receiptTypes as $receiptType)
                            <option value="{{ $receiptType }}">
                                {{ $receiptType }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>
    </div>

    @if (!is_null($selectedReceiptType))
        @if ($receipt == 'Delivery Receipt')
            <div class="form-group row">
                <label for="dr_number" class="col-md-4 col-form-label text-md-right">DR No.:</label>

                <div class="col-md-7">
                    <input wire:model.debounce.1500ms="drNumber" id="dr_number" type="text" class="form-control @error('dr_number') is-invalid @enderror" name="dr_number" placeholder="Delivery Receipt Number" required autofocus>

                    @error('dr_number')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @elseif ($receipt == 'Sales Invoice')
            <div class="form-group row">
                <label for="si_number" class="col-md-4 col-form-label text-md-right">SI No:</label>

                <div class="col-md-7">
                    <input wire:model.debounce.1500ms="siNumber" id="si_number" type="text" class="form-control @error('si_number') is-invalid @enderror" name="si_number" placeholder="Sales Invoice Number" required autofocus>

                    @error('si_number')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @endif

        <div class="form-group row">
            <label for="due_date_at" class="col-md-4 col-form-label text-md-right">Due Date:</label>

            <div class="col-md-7">
                <div class="input-group date" data-provide="datepicker">
                    <input id="due_date_at" type="text" class="form-control" readonly placeholder="Select date" value="{{ old('due_date_at', $selectedDueDate) }}" onchange='Livewire.emit("selectedDueDate", this.value)'/>
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="la la-calendar-check-o"></i>
                        </span>
                    </div>

                    @error('due_date_at')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- <div class="form-group row">
            <label for="receipt_date" class="col-md-4 col-form-label text-md-right">Receipt Date:</label>

            <div class="col-md-7">
                <div class="input-group date" data-provide="datepicker">
                    <input id="receipt_date" type="text" class="form-control" readonly placeholder="Select date" value="{{ old('receipt_date', $selectedReceiptDate) }}" onchange='Livewire.emit("selectedReceiptDate", this.value)'/>
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="la la-calendar-check-o"></i>
                        </span>
                    </div>

                    @error('receipt_date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div> --}}

        <div class="form-group row">
            <label for="receipt_date" class="col-md-4 col-form-label text-md-right">Receipt Date:</label>

            <div class="col-md-7">
                <div class="input-group date" id="kt_datetimepicker_1" data-target-input="nearest">
                    <input name="receipt_date" type="text" class="form-control datetimepicker-input" placeholder="Select date &amp; time" 
                    data-toggle="datetimepicker" data-target="#kt_datetimepicker_1"
                    onchange='Livewire.emit("selectedReceiptDate", this.value)'
                        {{-- @isset($cart)
                            @if ($cart->receipt_date)
                                value="{{ old('receipt_date', date('m/d/Y h:i A', strtotime($selectedReceiptDate))) }}"
                            @endif
                        @endisset --}}
                    >
                    <div class="input-group-append" data-target="#kt_datetimepicker_1" data-toggle="datetimepicker">
                        <span class="input-group-text">
                            <i class="ki ki-calendar"></i>
                        </span>
                    </div>

                    @error('receipt_date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>



        <div class="form-group row">
            <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

            <div class="col-md-7">
                <textarea wire:model.debounce.1500ms="description" id="description" placeholder="Enter description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description"></textarea>

                @error('description')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        Livewire.on('attachDrNumber', message => {
            toastr.success(message);
        });
        Livewire.on('attachSiNumber', message => {
            toastr.success(message);
        });
        Livewire.on('setDueDate', message => {
            toastr.success(message);
        });
        Livewire.on('setReceiptDate', message => {
            toastr.success(message);
        });
        Livewire.on('attachDescription', message => {
            toastr.success(message);
        });

        $('#dr_number').on('change', function (e) {
            @this.set('drNumber', e.target.value);
        });
        $('#si_number').on('change', function (e) {
            @this.set('siNumber', e.target.value);
        });
        $('#due_date_at').on('change', function (e) {
            @this.set('selectedDueDate', e.target.value);
        });

        // $('#receipt_date').on('change', function (e) {
        //     @this.set('selectedReceiptDate', e.target.value);
        // });
            
        $(document).ready(function () {
            $('#kt_datetimepicker_1').on('click.datetimepicker', function (e) {
                livewire.emit('selectedReceiptDate', e.date);

                // setInterval(() => {
                //     livewire.emit('selectedReceiptDate', e.date);
                // }, 2000);
            });
        });

        $('#description').on('change', function (e) {
            @this.set('description', e.target.value);
        });
    </script>
@endpush
