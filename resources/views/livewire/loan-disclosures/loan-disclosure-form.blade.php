<div class="w-100">
    <a href="{{ route('loans.show', [$loanId, 'loanTabDisplay' => 'disclosure-statement']) }}" class="btn btn-sm btn-primary mb-3">
        <i class="flaticon2-left-arrow icon-sm"></i>
        Back
    </a>
    <div class="card card-custom">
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
                            <div class="bg-white mb-5">
                                <div class="mb-4">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-2">Deductions</label>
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
                                        <span class="text-red-500">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
                                    <div class="my-2">
                                        <input wire:model.lazy="loanDeduction.amount" type="text"
                                            class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                        @error('loanDeduction.amount')
                                            <span class="text-red-500">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="w-100 d-flex justify-content-end">
                                    <button wire:click="addLoanDeduction" wire:loading.attr="disabled"
                                        class="rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                        Add
                                    </button>
                                </div>
                            </div>

                            <div class="border-top my-5"></div>
                            <div class="w-100 d-flex flex-col">
                                @foreach ($loanDeductions as $loanDeduction)
                                    <div class="d-flex align-items-center mb-3 rounded">
                                        <!--begin::Title-->
                                        <div class="d-flex flex-column flex-grow-1 mr-2">
                                            <span
                                                class="font-weight-bolder text-dark-75 text-md">@money($loanDeduction->amount ?? 0, 'PHP')</span>
                                            <span
                                                class="text-muted text-sm font-weight-bold">{{ $loanDeduction->loan_deduction_type }}</span>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <a wire:click="removeLoanDeduction({{ $loanDeduction->id }})"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                            <span class="svg-icon svg-icon-danger svg-icon-sm">
                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                    height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none"
                                                        fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24"
                                                            height="24" />
                                                        <path
                                                            d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                                            fill="#000000" fill-rule="nonzero" />
                                                        <path
                                                            d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                                            fill="#000000" opacity="0.3" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>
                                        </a>
                                        <!--end::Lable-->
                                    </div>
                                @endforeach
                            </div>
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

                            <table class="no-footer dtr-inline mt-5">
                                <tbody>
                                    <tr>
                                        <td class="flex justify-between">
                                            <h4>
                                                Upload Document <a href="#" class="text-sm italic">(Download
                                                    Form)</a>
                                            </h4>
                                        </td>
                                    </tr>

                                    @foreach ($loanFiles as $loanFile)
                                        <tr>
                                            <td style="width: 50%;">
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
                                                    'parentLivewireComponent' => 'loan-disclosures.loan-disclosure-form',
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
