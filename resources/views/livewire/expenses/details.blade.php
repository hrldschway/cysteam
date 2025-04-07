<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Expense Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if (!$expense->is_submitted && $expense->amount > 0)
                    <a href="{{ route('expenses.submit', $expense->id) }}" class="btn btn-primary btn-submit-expense">
                        <i class="icon-xl la la-send" text-success mr-5></i> Submit
                    </a>
                @elseif ($expense->is_submitted && $expense->amount > 0)
                    <button class="btn btn-light" disabled>Submitted</button>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">User</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $expense->user->id) }}">{{ $expense->user->name }}</a>
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Employee</span>
                                    </td>
                                    <td>
                                        @if ($expense->employee)
                                            <a href="{{ route('employees.show', $expense->employee->id) }}">{{ $expense->employee->first_name . ' ' . $expense->employee->last_name }}</a>
                                        @endif
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Supplier</span>
                                    </td>
                                    <td>
                                        @if ($expense->supplier)
                                            <a href="{{ route('suppliers.show', $expense->supplier->id) }}">
                                                {{ $expense->supplier->name }}
                                            </a>
                                        @elseif ($expense->payee)
                                            {{ $expense->payee }}
                                        @else
                                            No supplier attached!
                                        @endif
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Asset</span>
                                    </td>
                                    <td>
                                        @if ($expense->asset)
                                            <a href="{{ route('assets.show', $expense->asset->id) }}">
                                                {{ $expense->asset->name }}    
                                            </a>
                                        @endif
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Reference</span>
                                    </td>
                                    <td>
                                        {{ $expense->reference }}
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Particulars</span>
                                    </td>
                                    <td>
                                        {{ $expense->particulars }}
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Amount</span>
                                    </td>
                                    <td>
                                        @money($expense->amount ?? 0, 'PHP')
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Expense Date</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($expense->expense_at)->format('F j, Y') }}
                                    </td>
                                </tr>
    
                                @if ($expense->trucking_id)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Trucking</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('truckings.show', $expense->trucking->id) }}" class="btn-link">
                                                {{ $expense->trucking->name }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
    
                                @if ($expense->expenseDistributions->isNotEmpty() || $expense->is_paid)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Marked as Paid</span>
                                        </td>
                                        <td>
                                            @if($expense->is_paid)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            @else
                                                <div class="row justify-content-end mr-3">
                                                    <a href="{{ route('expenses.markAsPaid', $expense->id) }}"
                                                        class="btn btn-sm btn-primary btn-mark-as-paid" data-toggle="tooltip"
                                                        data-title="Mark Expense as Paid">
                                                        Mark as Paid
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
    
                                <tr>
                                    <td class="align-top">
                                        @livewire(
                                            'uploads.upload-care',
                                            [
                                                'fileId' => $expense->id,
                                                'fileType' => get_class($expense),
                                                'parentLivewireComponent' => 'expenses.details',
                                                'parentListener' => 'refresh',
                                                'buttonLabel' => 'Upload File',
                                            ],
                                            key('expense-upload-file-' . $expense->id),
                                        )
                                    </td>
                                    <td class="align-top" colspan="2">
                                        <div class="d-flex align-items-center flex-wrap">
                                            @foreach ($supportingFiles as $file)
                                                <button class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                    <a href="{{ $file->url }}" target="_blank">
                                                        <i class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                        <span class="text-dark-50">
                                                            {{ $file->name }}
                                                        </span>
                                                    </a>
                                                    <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="flaticon-edit text-warning ml-5"></i>
                                                    <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6" role="status" aria-hidden="true"></span>
                                                    <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="flaticon-delete text-danger ml-1"></i>
                                                    <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6" role="status" aria-hidden="true"></span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->
    
    @if($expense->expenseDistributions->isEmpty())
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Create Multiple Expense Distributions
                    </h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <table id="itemTable" class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Particulars</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Account</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td><input type="text" name="particulars[]" class="form-control"></td>
                            <td><input type="text" name="description[]" class="form-control"></td>
                            <td><input type="number" name="quantity[]" class="form-control"></td>
                            <td><input type="number" name="unitPrice[]" class="form-control"></td>
                            <td>
                                <select name="account[]" class="form-control">
                                    <option value="{{ null }}">Select an account</option>
                                    @foreach ($accountTitles as $accountTitle)
                                        <option value="{{ $accountTitle->id }}">{{ $accountTitle->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="align-middle"><div class="amount"></div></td>
                            <td class="align-middle text-right">
                                {{-- <button type="button" class="btn btn-danger remove-row btn-sm">Remove</button> --}}
                                <button
                                    class="btn btn-icon btn-light btn-hover-danger remove-row btn-sm mx-1" title="Remove row">
                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="border-0">
                                <button type="button" id="add-row" class="btn btn-secondary btn-sm">
                                    <i class="flaticon-add icon-md"icon-md"></i>
                                    Add Row
                                </button>
                            </td>
                            <td class="border-0"></td>
                            <td class="border-0"></td>
                            <td class="border-0"></td>
                            <td class="border-0 text-right">
                                <strong>Total Amount:</strong>
                            </td>
                            <td class="border-0">
                                <span id="total-amount"></span>
                            </td>
                            <td class="border-0"></td>
                        </tr>
                    </tbody>
                </table>
                <div class="w-100 d-flex justify-content-end">
                    <button type="button" id="save-button" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    @else
        @livewire('expenses.expense-distribution', ['expenseId' => $expense->id])
    @endif    
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-expense').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-expense').attr('href');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function(e) {
            $('.btn-mark-as-paid').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Mark as Paid!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-mark-as-paid').attr('href');
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            renderAccountTitle1Select();
            // Add new row
            $('#add-row').on('click', function() {
                var newRow = $('.item-row:last').clone();
                newRow.find('input').val('');
                newRow.find('.amount').text('');
                newRow.insertAfter('.item-row:last');
                renderAccountTitleSelect(newRow);
            });

            // Remove row
            $(document).on('click', '.remove-row', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('.item-row').remove();
                    calculateTotalAmount();
                }
            });

            // Calculate amount
            $(document).on('input', 'input[name="quantity[]"], input[name="unitPrice[]"]', function() {
                var row = $(this).closest('.item-row');
                var quantity = parseFloat(row.find('input[name="quantity[]"]').val()) || 0;
                var unitPrice = parseFloat(row.find('input[name="unitPrice[]"]').val()) || 0;
                var amount = quantity * unitPrice;
                row.find('.amount').text(amount.toFixed(2));

                calculateTotalAmount();
            });

            function renderAccountTitleSelect(newRow)
            {
                newRow.find('.account_title').select2({
                    placeholder: 'Select Account Title.',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('expenses.accountTitles') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });
            }

            function renderAccountTitle1Select()
            {
                $('.account_title').select2({
                    placeholder: 'Select Account Title.',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('expenses.accountTitles') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });
            }

            // Calculate total amount
            function calculateTotalAmount() {
                var totalAmount = 0;
                $('.item-row').each(function() {
                    var amount = parseFloat($(this).find('.amount').text()) || 0;
                    totalAmount += amount;
                });
                $('#total-amount').text(totalAmount.toFixed(2));
            }

            // Save button click
            $('#save-button').on('click', function() {
                // Show confirmation message using SweetAlert
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Are you sure you want to save the data?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Save',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        var data = [];

                        $('.item-row').each(function() {
                            var row = $(this);
                            var particulars = row.find('input[name="particulars[]"]').val();
                            var description = row.find('input[name="description[]"]').val();
                            var quantity = parseFloat(row.find('input[name="quantity[]"]').val()) || 0;
                            var unitPrice = parseFloat(row.find('input[name="unitPrice[]"]').val()) || 0;
                            var account = row.find('select[name="account[]"]').val();
                            var amount = parseFloat(row.find('.amount').text()) || 0;

                            console.log('select', account);

                            if (row.find('input[name="particulars[]"]').val().trim().length > 0 && row.find('.amount').text().length > 0) {
                                data.push({
                                    particulars: particulars,
                                    description: description,
                                    quantity: quantity,
                                    unitPrice: unitPrice,
                                    account: account,
                                    amount: amount
                                });
                            }
                        });


                        if (!data) {
                            return;
                        }
                        // Disable save button and show loading state
                        $('#save-button').prop('disabled', true).text('Saving...');
                        console.log('data', data);
                        // Send data to the backend API
                        $.ajax({
                            url: '/expenses/{{ $expense->id }}/save-expense-distribution',
                            method: 'POST',
                            data: JSON.stringify(data),
                            contentType: 'application/json',
                            success: function(response) {
                                // Handle success response
                                console.log('Data saved successfully:', response);
                                // Enable save button and reset text
                                $('#save-button').prop('disabled', false).text('Save');
                                // Show success message using SweetAlert
                                Swal.fire({
                                    title: "Success",
                                    text: "Data saved successfully!",
                                    icon: "success",
                                    confirmButtonText: "Ok"
                                }).then(function(result) {
                                    location.reload();
                                });
                            },
                            error: function(error) {
                                // Show generic error message using SweetAlert
                                Swal.fire('Error', 'Error saving data. Please try again.', 'error');
                                $('#save-button').prop('disabled', false).text('Save');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
