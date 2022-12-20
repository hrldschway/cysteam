<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title w-100 d-flex justify-content-between align-items-center">
            <h3 class="card-label">
                Disclosure Statement & Acknowledgment Receipt
            </h3>
            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="true">
                    <i class="ki ki-bold-more-ver"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                    <ul class="navi navi-hover">
                        <li class="navi-item">
                            <a href="{{ route('loans.printDisclosureReceipt', $loan->id) }}" target="_blank"
                                class="navi-link cursor-pointer" title="Edit claim">
                                <span class="navi-icon mr-1"><i class="la la-download"></i></span>
                                <span class="navi-text">Download</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div>
            <div class="row">
                <div class="col-6 border-right">
                    <div class="card card-custom mb-10 p-5">
                        <table class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <tbody>
                                <tr>
                                    <td style="width: 50%;">
                                        <span class="text-xl">
                                            Deductions
                                        </span>
                                    </td>
                                    <td>
                                        <div class="my-2">
                                            <div wire:ignore>
                                                <select id="loan-deduction-type" class="form-control">
                                                    @foreach ($loanDeductionTypes as $loanDeductionType)
                                                        <option value=""></option>
                                                        <option value="{{ $loanDeductionType }}">
                                                            {{ ucwords($loanDeductionType) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @error('loanDeduction.loan_deduction_type')
                                                <span class="text-red-500">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                        <span class="text-xl">
                                            Amount
                                        </span>
                                    </td>
                                    <td>
                                        <div class="my-2">
                                            <input wire:model.lazy="loanDeduction.amount" type="text"
                                                class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                            @error('loanDeduction.amount')
                                                <span class="text-red-500">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                    </td>
                                    <td class="pt-5 text-right">
                                        <span class="rounded-md">
                                            <button wire:click="addLoanDeduction" wire:loading.attr="disabled"
                                                class="rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                                Add
                                            </button>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="border-top my-5"></div>

                        @foreach ($loanDeductions as $loanDeduction)
                            <table class="no-footer dtr-inline mt-5">
                                <tbody>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                {{ $loanDeduction->loan_deduction_type }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <span class="text-xl mr-2">
                                                @money($loanDeduction->amount ?? 0, 'PHP')
                                            </span>
                                            <button wire:click="removeLoanDeduction({{ $loanDeduction->id }})"
                                                data-toggle="tooltip" title="Remove Deduction"
                                                class="btn btn-sm btn-icon btn-danger cursor-pointer">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        @endforeach
                    </div>
                </div>

                <div class="col-6">
                    <div class="card card-custom mb-10 p-5">
                        <table class="no-footer dtr-inline">
                            <tbody>
                                <tr>
                                    <td style="width: 50%;">
                                        <span class="text-xl">
                                            Net Proceeds
                                        </span>
                                    </td>
                                    <td style="width: 50%;">
                                        <span class="text-xl">
                                            @money($loan->net_proceeds ?? 0, 'PHP')
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                        <span class="text-xl">
                                            Received By:
                                        </span>
                                    </td>
                                    <td class="flex flex-col">
                                        <div class="d-flex">
                                            <input wire:model="loan.disclosure_received_by" type="text"
                                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md d-block">

                                            <span class="rounded-md ml-2 d-block">
                                                <button wire:click="saveLoan" wire:loading.attr="disabled"
                                                    class="rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                                    <i class="fa fa-check text-white"></i>
                                                </button>
                                            </span>
                                        </div>

                                        <div class="d-block">
                                            @error('loan.disclosure_received_by')
                                                <span class="text-red-500 d-block">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="border-top my-5"></div>

                        <table class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <tbody>
                                <tr>
                                    <td class="flex justify-between">
                                        <h4>
                                            Upload Document <a href="#" class="text-sm italic">(Download Form)</a>
                                        </h4>
                                    </td>
                                </tr>

                                @foreach ($loanFiles as $loanFile)
                                    <tr>
                                        <td style="max-width: 100px; white-space: normal !important;">
                                            <a href="{{ $loanFile->url }}" class="text-xl" target="_blank">
                                                {{ $loanFile->name }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td>
                                        @livewire(
                                            'uploads.upload-care',
                                            [
                                                'fileId' => $loan->id,
                                                'fileType' => get_class($loan),
                                                'sourceClass' => App\Models\LoanDeduction::class,
                                                'parentLivewireComponent' => 'loan-disclosures.loan-disclosure-index',
                                                'parentListener' => 'refresh',
                                                'buttonLabel' => 'Add File',
                                            ],
                                            key('loan-upload-file-' . $loan->id),
                                        )
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderLoanDeductionTypeSelect();

        window.addEventListener('reset-loan-deduction-select', event => {
            $("#loan-deduction-type").val('').trigger('change');
        });
    });

    function renderLoanDeductionTypeSelect() {
        $('#loan-deduction-type').select2({
            placeholder: 'Select a deduction type.',
            width: "100%",
        });

        $('#loan-deduction-type').on('change', function(e) {
            @this.set('loanDeduction.loan_deduction_type', e.target.value);
        });
    }
</script>
