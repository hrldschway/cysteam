<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Fully Paid Loan
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Amount:
            </label>

            <input wire:model.lazy="amount" type="text" placeholder="Enter amount"
                class="form-control-solid appearance-none border rounded w-full p-3 text-right text-gray-700 leading-tight focus:outline-none text-md">

            @error('amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="border rounded">
            <div class="form-app-create">
                <label class="block text-center text-gray-700 text-2xl font-bold my-5">
                    Amortization:
                </label>

                <div class="form-group row">
                    <label for="interest" class="col-md-4 col-form-label text-md-right">
                        Interest Method:
                    </label>
                    <div class="col-md-7">
                        <select name="interestMethod" id="interestMethod" class="custom-select form-control">
                            <option value="Flat Interest">Flat Interest</option>
                            <option value="Diminishing Balance">Diminishing Balance</option>
                        </select>

                        @error('interestMethod')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="interest" class="col-md-4 col-form-label text-md-right">
                        Interest:
                    </label>
                    <div class="col-md-7">
                        <select wire:model.lazy="interest" class="custom-select form-control" id="interest"
                            data-placeholder="Select interest.">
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

                        @error('interest')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="vatPercentage" class="col-md-4 col-form-label text-md-right">
                        VAT:
                    </label>
                    <div class="col-md-7">
                        <select wire:model.lazy="vatPercentage" class="custom-select form-control" id="vatPercentage"
                            data-placeholder="Select VAT percentage">
                            <option value="0">No VAT</option>
                            <option value="0.12">12%</option>
                        </select>

                        @error('vatPercentage')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="firstDueDate" class="col-md-4 col-form-label text-md-right">
                        First Due Date:
                    </label>

                    <div class="col-md-7">
                        <div class="input-group date" id="">
                            <input wire:model.lazy="firstDueDate" id="datepicker-first-due-date" type="text"
                                class="form-control datepicker field" name="due_date" readonly
                                placeholder="Select date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>

                        @error('firstDueDate')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="terms" class="col-md-4 col-form-label text-md-right">Terms:</label>

                    <div class="col-md-7 d-flex p-0">
                        <div class="col-md-6">
                            <input wire:model.lazy="terms" id="terms" type="number" class="form-control field"
                                placeholder="Enter number of term">
                            @error('terms')
                                <span class="text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <select wire:model.lazy="termsType" class="custom-select form-control" id="termsType"
                                data-placeholder="Select term type">
                                <option value="Months">Months</option>
                            </select>

                            @error('termsType')
                                <span class="text-red-500">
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
                    <div class="col-md-7">
                        <select wire:model.lazy="repaymentFrequency" class="custom-select form-control"
                            id="repaymentFrequency" data-placeholder="Select repayment frequency">
                            <option value="Daily">Daily</option>
                            <option value="Weekly">Weekly</option>
                            <option value="Bi-Monthly">Bi-Monthly</option>
                            <option value="Monthly">Monthly</option>
                        </select>

                        @error('repaymentFrequency')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white-50 flex justify-end my-5">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 
                  font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(e) {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }

        $('#datepicker-first-due-date').datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows
        });


        $('#datepicker-first-due-date').on('change', function(e) {
            @this.set('firstDueDate', e.target.value);
        });

        @this.set('interest', $('#interest').val());
        @this.set('interestMethod', $('#interestMethod').val());
        @this.set('vatPercentage', $('#vatPercentage').val());
        @this.set('termsType', $('#termsType').val());
        @this.set('repaymentFrequency', $('#repaymentFrequency').val());
    });
</script>
