<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">
                        Loan Calculator
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <div class="form-app-create">
                    @csrf
                    <div class="form-group row">
                        <label for="principalAmount" class="col-md-4 col-form-label text-md-right">
                            Principal Amount:
                        </label>

                        <div class="col-md-6">
                            <input wire:model="principalAmount" type="text" class="form-control field"
                                placeholder="Enter principal amount" required autofocus>
                            @error('principalAmount')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="borrower" class="col-md-4 col-form-label text-md-right">
                            Interest:
                        </label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select class="form-control searchable-select field" id="interest-input"
                                    data-placeholder="Select interest">
                                    <option value="">Select Interest Rate</option>
                                    <option value="1">1%</option>
                                    <option value="2">2%</option>
                                    <option value="3">3%</option>
                                    <option value="4">4%</option>
                                    <option value="5">5%</option>
                                    <option value="6">6%</option>
                                    <option value="7">7%</option>
                                    <option value="8">8%</option>
                                    <option value="9">9%</option>
                                    <option value="10">10%</option>
                                </select>
                            </div>
                            <input wire:model="interest" type="hidden" id="hidden-interest-input">
                            @error('interest')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="interestMethod" class="col-md-4 col-form-label text-md-right">
                            Interest Method:
                        </label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select class="form-control searchable-select field" id="interest-method-input"
                                    data-placeholder="Select interest method">
                                    <option value="">Select Interest Method</option>
                                    <option value="Flat Interest">Flat Interest</option>
                                    <option value="Diminishing Balance">Diminishing Balance</option>
                                </select>
                            </div>
                            <input wire:model="selectInterestMethod" type="hidden" id="hidden-interest-method-input">
                            @error('selectInterestMethod')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="firstDueDate" class="col-md-4 col-form-label text-md-right">
                            First Due Date:
                        </label>

                        <div class="col-md-6">
                            <div class="input-group date">
                                <input wire:model="firstDueDate" type="text" id="first-due-date-input"
                                    class="form-control datepicker field" name="due_date" readonly
                                    placeholder="Select date" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>
                            @error('firstDueDate')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="terms" class="col-md-4 col-form-label text-md-right">
                            Terms:
                        </label>

                        <div class="col-md-6 d-flex p-0">
                            <div class="col-md-6">
                                <input wire:model="noOfTerms" type="number" id="no-of-terms-input"
                                    class="form-control field" placeholder="Enter number of term">
                                @error('noOfTerms')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select class="form-control searchable-select field" id="terms-input"
                                        data-placeholder="Select term">
                                        <option value=""></option>
                                        <option value="Months" selected>Months</option>
                                    </select>
                                </div>
                                <input wire:model="termsType" type="hidden" id="hidden-terms-input" value="Months">
                                @error('termsType')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="borrower" class="col-md-4 col-form-label text-md-right">
                            Repayment Frequency:
                        </label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select class="form-control searchable-select field" id="repayment-frequency-input"
                                    data-placeholder="Select repayment frequency">
                                    <option value=""></option>
                                    @foreach ($repaymentFrequencies as $repaymentFrequency)
                                        <option value="{{ $repaymentFrequency }}">
                                            {{ $repaymentFrequency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <input wire:model="selectedRepaymentFrequency" type="hidden" id="hidden-repayment-frequency-input">
                            @error('selectedRepaymentFrequency')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- @if($debugMessage)
                    <div class="form-group row">
                        <div class="col-md-10 offset-md-1">
                            <div class="alert alert-info">
                                Debug: {{ $debugMessage }}
                            </div>
                        </div>
                    </div>
                    @endif --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:click="generateAmortization" wire:loading.attr="disabled"
                                wire:target="generateAmortization" class="btn btn-primary">
                                <span wire:loading wire:target="generateAmortization"
                                    class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span wire:loading wire:target="generateAmortization">
                                    Generating...
                                </span>
                                <span wire:loading.remove wire:target="generateAmortization">
                                    Generate Amortization
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($amortizationSchedules->isNotEmpty())
            <div class="card card-custom mb-10 mt-5">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Amortization Schedule
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <button wire:click="printAmortizationSchedule" class="btn btn-primary btn-icon"
                            data-toggle="tooltip" title="Print Amortization Schedule">
                            <i class="icon-xl la la-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th>Due Date</th>
                                            <th>Principal</th>
                                            <th>Interest</th>
                                            <th>VAT</th>
                                            <th>Total Payment</th>
                                            <th class="text-right">Running Balance</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($amortizationSchedules as $amortizationSchedule)
                                            <tr>
                                                <td>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ Arr::get($amortizationSchedule, 'due_date') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money(Arr::get($amortizationSchedule, 'principal_amount', 0), 'PHP')
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money(Arr::get($amortizationSchedule, 'interest', 0), 'PHP')
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money(Arr::get($amortizationSchedule, 'vat', 0), 'PHP')
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money(Arr::get($amortizationSchedule, 'total_due', 0), 'PHP')
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money(Arr::get($amortizationSchedule, 'running_balance', 0), 'PHP')
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderInterestSelect();
            renderInterestMethodSelect();
            renderFirstDueDateDatepicker();
            renderTermsSelect();
            renderRepaymentFrequencySelect();
            
            // Set default values
            $('#terms-input').val('Months').trigger('change');
            $('#interest-method-input').val('Flat Rate').trigger('change');
        });

        function renderInterestSelect() {
            $('#interest-input').on('change', function(e) {
                let value = e.target.value;
                $('#hidden-interest-input').val(value).trigger('input');
                @this.set('interest', value);
            });
        }

        function renderInterestMethodSelect() {
            $('#interest-method-input').on('change', function(e) {
                let value = e.target.value;
                $('#hidden-interest-method-input').val(value).trigger('input');
                @this.set('selectInterestMethod', value);
            });
        }

        function renderFirstDueDateDatepicker() {
            $('#first-due-date-input').on('change', function(e) {
                let value = e.target.value;
                @this.set('firstDueDate', value);
            });
        }

        function renderTermsSelect() {
            $('#terms-input').on('change', function(e) {
                let value = e.target.value || 'Months';
                $('#hidden-terms-input').val(value).trigger('input');
                @this.set('termsType', value);
            });
        }

        function renderRepaymentFrequencySelect() {
            $('#repayment-frequency-input').on('change', function(e) {
                let value = e.target.value;
                $('#hidden-repayment-frequency-input').val(value).trigger('input');
                @this.set('selectedRepaymentFrequency', value);
            });
        }
    </script>
@endpush
