@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('payables.index') }}" class="text-primary">Overview</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Create Disbursement</a>
</li>
@endsection

@section('content')
<!-- New Version Banner -->
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-rocket fa-2x text-primary me-3"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-1">✨ Try the New Enhanced Disbursement Experience!</h5>
                    <p class="mb-2">We've created a faster, more intuitive disbursement form with real-time partner search, improved design, and better performance.</p>
                </div>
                <div>
                    <a href="{{ route('disbursements.createLivewire') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-right me-1"></i>Try New Version
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 d-flex">

        <div class="col-md-6">
            <form method="POST" action="{{ route('disbursements.store') }}" id="disbursement-form">
                @csrf
                @include('disbursement._form')
            </form>
        </div>

        <div class="col-md-6 supplier-wrapper" style="display: none">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-label">
                        Payable Transactions
                    </h5>
                    <div>
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <tbody id="payable-transactions"></tbody>
                            </table>
                            <!--end: Datatable-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
		var selectedPartner = [];
		var payableTransactions = [];
		var isDisbursementActive = false;
        $(document).ready(function() {
            renderPartners();

			$('#partner').on('select2:select', handlePartnerSelect);

			$(document).on('click', '.btn-create-disbursement', function(){
				var selectedPayableTransactions = getPayableTransactions();
				var form = $('#disbursement-form').serializeArray();

				form.push({ "payableTransactions": selectedPayableTransactions});

				var data = {
					"payableTransactions": selectedPayableTransactions,
					"amount": $('#amount').val(),
					"total_payable": $('#total-payable').val(),
					"mode_of_payment": $('#mode_of_payment').val(),
					"bank_name": $('#bank_name').val(),
					"check_number": $('#check_number').val(),
					"particulars": $('#particulars').val(),
					"reference": $('#reference').val(),
					"remarks": $('#remarks').val(),
					"disburse_at": $('#disburse_at').val(),
					"partner_id": selectedPartner.partner_id,
					"partner_type": selectedPartner.partner_type,
				}

				createDisbursement($(this), data);
			});

			$(document).on('change', '.check-payable-transactions', function() {
				var totalPayable = 0;  // Reset to zero
				
				// Loop through each checked checkbox
				$('.check-payable-transactions:checked').each(function() {
					var payableTransactionAmount = parseFloat($(this).parents('.payable-transaction-item').find('.payable-transaction-amount').val());
					totalPayable += payableTransactionAmount;  // Sum up
				});

				// Display and store the total
				$('.total-payable-display').html(parseFloat(totalPayable).toLocaleString());
				$('#total-payable').val(totalPayable.toFixed(2));
			});

			$(document).on('change', '#mode_of_payment', function(){
				if ($(this).val() == "Check") {
					$('.bank-wrapper').show();
				}else{
					$('.bank-wrapper').hide();
				}
			});
        });

        function renderPartners()
        {
            $('#partner').select2({
                placeholder: 'Select a partner.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 1,
                ajax: {
                    url: "{{ route('payables.partners') }}",
                    delay: 100,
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

		function getPayableTransactions() {
			var selectedPayableTransacions = new Array();

            $("#payable-transactions input[type=checkbox]:checked").each(function () {
                selectedPayableTransacions.push(this.value);
            });

			return selectedPayableTransacions;
		}

		function createDisbursement(_this, data) {
			setTimeout(function(){
				if (isDisbursementActive) {
					return false;
				}

				_this.html('Loading...');

				$('.error-msg-wrapper').hide();
				isDisbursementActive = $.ajax({
					type: "POST",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: '{{ route('disbursements.store') }}',
					data: data
				})
				.done(function(data) {
					alert('Success!');
					
					// Handle updated transactions from backend response
					if (data.updatedTransactions) {
						$.each(data.updatedTransactions, function(index, transaction) {
							var transactionRow = $(`input[value="${transaction.id}"]`).closest('tr');
							
							if (transaction.is_fully_paid) {
								// Remove fully paid transactions
								transactionRow.remove();
							} else {
								// Update partially paid transactions with new balance
								var amountElement = transactionRow.find('.payable-transaction-amount');
								var balanceDisplayElement = transactionRow.find('.balance-display');
								
								// Update hidden amount value
								amountElement.val(transaction.new_balance);
								
								// Update displayed balance with formatting
								balanceDisplayElement.text(parseFloat(transaction.new_balance).toLocaleString());
								
								// Uncheck the checkbox for partial payments
								transactionRow.find('.check-payable-transactions').prop('checked', false);
							}
						});
					} else {
						// Fallback: Remove all checked transactions (old behavior)
						$('.check-payable-transactions:checked').each(function() {
							$(this).closest('tr').remove();
						});
					}
					
					// Reset total payable display
					$('#total-payable').val(0);
					$('.total-payable-display').html('0');
					
					// Reset payment form fields only
					$('#disburse_at').val('');
					$('#amount').val('');
					$('#mode_of_payment').val('Cash').trigger('change');
					$('#bank_name').val('');
					$('#check_number').val('');
					$('#particulars').val('');
					$('#reference').val('');
					$('#remarks').val('');
					
					// Hide bank wrapper
					$('.bank-wrapper').hide();
					
					// Check if there are no more payable transactions left
					if ($('#payable-transactions tr').length === 0) {
						$('#payable-transactions').append(`
							<tr>
								<td class="text-center text-muted">
									<i>No payable transactions available</i>
								</td>
							</tr>
						`);
					}
				})
				.fail(function(data) {
					$.each( data.responseJSON.errors, function( key, value ) {
						$('.error-' + key).show().find('strong').html(value);
					});
				})
				.always(function() {
					isDisbursementActive = false;
					_this.html('Create disbursement');
				});
			}, 200);
		}

		function handlePartnerSelect(e) {
			selectedPartner = e.params.data;
			const payableTransactions = selectedPartner.payable_transactions;

			// Update Supplier Details
			$('.supplier-name').text(selectedPartner.text);
			$('.supplier-tin').text(selectedPartner.tin);
			$('.supplier-withholding-tax').text(selectedPartner.withholding_tax);
			$('.supplier-vat-type').text(selectedPartner.vat_type);
			$('.supplier-total-payable').text(parseFloat(selectedPartner.total_payable).toLocaleString());

			$('.supplier-wrapper').show();
			$('#payable-transactions').empty();

			// Iterate over payable transactions and populate the table
			$.each(payableTransactions, function(_, value) {
				let particular = getParticular(value);
				let due_date_at = value.due_date_at ? `Due date: ${value.due_date_at}` : '';
				let formattedBalance = parseFloat(value.balance).toLocaleString();  // Add comma as thousands separator

				$('#payable-transactions').append(`
					<tr>
						<td>
							<div class="d-flex align-items-center payable-transaction-item">
								<input type="checkbox" value="${value.id}" class="form-checkbox h-6 w-6 text-blue-500 mr-3 payable-transactions check-payable-transactions">
								<input type="hidden" value="${value.balance}" class="payable-transaction-amount">
								<div class="ml-3">
									<span class="text-dark-75 line-height-sm d-block pb-2 font-weight-bolder">
										${particular}
									</span>
									<span class="text-dark-75 line-height-sm d-block pb-2 balance-display">
										${formattedBalance}
									</span>
									<span class="text-muted line-height-sm d-block pb-2">
										${due_date_at}
									</span>
								</div>
							</div>
						</td>
					</tr>
				`);
			});
		}


		function getParticular(value) {
			switch (value.source_type) {
				case "App\\Models\\PurchaseOrder":
					return `${value.source.name}(${value.source.purchase_order_no})`;
				case "App\\Models\\Liquidation":
					return `Petty Cash (${value.source.series_id})`;
				case "App\\Models\\EmployeeLoan":
					return "Loan";
				case "App\\Models\\CashAdvanceTransaction":
					return `Cash Advance (${moment(value.source.date ?? now()).format('MMMM DD, YYYY')})`;
				default:
					return value.source.particulars;
			}
		}
    </script>
@endpush
