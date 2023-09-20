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

			$('#partner').on('select2:select', function (e) {
				selectedPartner = e.params.data;
				payableTransactions = selectedPartner.payable_transactions;

				$('.supplier-name').html(selectedPartner.text);
				$('.supplier-tin').html(selectedPartner.tin);
				$('.supplier-withholding-tax').html(selectedPartner.withholding_tax);
				$('.supplier-vat-type').html(selectedPartner.vat_type);
				$('.supplier-total-payable').html(selectedPartner.total_payable);
				$('.supplier-wrapper').show();
				$('#payable-transactions').html('');

				$.each( payableTransactions, function( key, value ) {
					var particular = "";
					var due_date_at = value.due_date_at ? "Due date: " + value.due_date_at : "";
					switch (value.source_type) {
						case "App\\Models\\PurchaseOrder":
							particular = value.source.name + "("+ value.source.purchase_order_no +")";
						break;
						case "App\\Models\\Liquidation":
							particular = "Petty Cash ("+ value.source.series_id +")";
						break;
						case "App\\Models\\EmployeeLoan":
							particular = "Loan";
						break;
						case "App\\Models\\CashAdvanceTransaction":
							particular = "Cash Advance (" + moment(value.source.date ?? now()).format('MMMM DD, YYYY') + ")";
						break;
						default:
							particular = value.source.particulars;
						break;
					}

					$('#payable-transactions').append(`
						<tr>
							<td>
								<div class="d-flex align-items-center payable-transaction-item">
									<input type="checkbox" value="`+ value.id +`" class="form-checkbox h-6 w-6 text-blue-500 mr-3 payable-transactions check-payable-transactions">
									<input type="hidden" value="`+ value.balance +`" class="payable-transaction-amount">
									<div class="ml-3">
										<span class="text-dark-75 line-height-sm d-block pb-2 font-weight-bolder">
											`+ particular +`
										</span>
										<span class="text-dark-75 line-height-sm d-block pb-2">
											`+ value.balance +`
										</span>
										<span class="text-muted line-height-sm d-block pb-2">
											`+ due_date_at +`
										</span>
									</div>
								</div>
							</td>
						</tr>
					`);
				});
			});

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

			$(document).on('change', '.check-payable-transactions', function(){
				var totalPayable = parseFloat($('.total-payable-display').text());
				var payableTransactionAmount = parseFloat($(this).parents('.payable-transaction-item').find('.payable-transaction-amount').val());

				if (this.checked) {
					totalPayable = totalPayable + payableTransactionAmount;
				}else{
					totalPayable = totalPayable - payableTransactionAmount;
				}

				$('.total-payable-display').html(totalPayable);
				$('#total-payable').val(totalPayable);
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
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('payables.partners') }}",
                    delay: 250,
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
					window.location.href = '/disbursements/create';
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
    </script>
@endpush
