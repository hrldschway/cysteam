@push('scripts')
	<script type="text/javascript">
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
		}
	});

	$(function(){
		$('body').on('click', '#btnGenerateAmortizationSchedule', function() {
			var createAmortizationData = {};
			var isMissingField = true;

			$('.invalid-feedback').html('');
			$(".field").each(function() {
				let fieldLength = $(this).val().trim().length;
				if(fieldLength <= 0) {
					$('#'+$(this).attr('id')+'Error').html('Field\'s required');
					$(this).parents('.form-group').find('.invalid-feedback').show();
					isMissingField = false;
				}

				if($(this).attr('id') === 'principalAmount' && fieldLength > 0) {
					if (parseFloat($(this).val()) <= parseFloat(0)) {
						$('#'+$(this).attr('id')+'Error').html('Invalid value');
						$(this).parents('.form-group').find('.invalid-feedback').show();
					}
				}

				createAmortizationData[$(this).attr('id')] = $(this).val().trim();
			}).promise().done(function(){
				if (isMissingField) {
					generateAmortizationSchedule(createAmortizationData);
				}
			});
		})

		@if(isset($loan) && $loan)
		$('body').on('click', '#btnConfirmAmortizationSchedule', function() {
			$.ajax({
				method: "POST",
				url: "/borrowers/" + {{ $loan->borrower_id }} + "/loans/" + {{ $loan->id }} + "/generate-amortizations/confirmed",
				data: [],
				beforeSend: (function() {
					$('#btnConfirmAmortizationSchedule').attr('disabled', 'true').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Confirming...');
				})
			})
			.done(function( response ) {
				$('#btnConfirmAmortizationSchedule').html('Confirmed')
				window.location = "/loans/" + {{ $loan->id }};
			});
		});
		@endif
	});

	function generateAmortizationSchedule(amortizationDataRequest) {
		amortizationDataRequest.firstDueDate = moment(amortizationDataRequest.firstDueDate).format('YYYY-MM-DD');
		$.ajax({
			method: "POST",
			url: '{{$endpointAmortizationUrl }}',
			data: amortizationDataRequest,
			beforeSend: (function() {
				$('.amortizationSchedules').html('');
				$('#btnGenerateAmortizationSchedule').attr('disabled', 'true').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generating...');
			})
		})
		.done(function( response ) {
			var responseObj = $.parseJSON(response);
			if (responseObj.amortizationSchedules) {
				$.each (responseObj.amortizationSchedules, function(index, item) {
					$('.amortizationSchedules').append(amortizationScheduleTr(item));
				});
				$('.amortization-table').show();
				$('#btnGenerateAmortizationSchedule').removeAttr('disabled').html('Generate Amortization')
			}
		});
	}

	function amortizationScheduleTr(data) {
		return `
			<tr>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.due_date}
					</span>
				</td>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.principal_amount}
					</span>
				</td>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.interest}
					</span>
				</td>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.vat}
					</span>
				</td>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.total_due}
					</span>
				</td>
				<td class="text-right">
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.running_balance}
					</span>
				</td>
			</tr>
		`;
	}
	</script>
@endpush