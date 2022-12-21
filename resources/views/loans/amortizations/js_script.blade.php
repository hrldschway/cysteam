@push('scripts')
	<script type="text/javascript">
	const test = "/borrowers/" + {{ $loan->borrower_id }} + "/loans/"
				+ {{ $loan->id }} + "/generate-amortizations";
		console.log('test: 0', test);
	$(function(){
		$('body').on('click', '#btnGenerateAmortizationSchedule', function() {
			var createAmortizationData = {};
			var isMissingField = true;

			$('.invalid-feedback').html('');
			$(".field").each(function() {
				let fieldLength = $(this).val().trim().length;
				if(fieldLength <= 0) {
					$('#'+$(this).attr('id')+'Error').html('Fields required');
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
	});

	function generateAmortizationSchedule(amortizationDataRequest) {
		$.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                  }
              });

		$.ajax({
			method: "POST",
			url: "/borrowers/" + {{ $loan->borrower_id }} + "/loans/"
				+ {{ $loan->id }} + "/generate-amortizations",
			data: amortizationDataRequest,
			beforeSend: (function() {
				$('.amortizationSchedules').html('');
			})
		})
		.done(function( response ) {
			var responseObj = $.parseJSON(response);
			if (responseObj.amortizations) {
				$.each (responseObj.amortizations, function(index, item) {
					$('.amortizationSchedules').append(amortizationScheduleTr(item));
				});
			}
		});
	}

	function amortizationScheduleTr(data) {
		console.log('data', data);
		return `
			<tr>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.dueDate}
					</span>
				</td>
				<td>
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.principalAmount}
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
						${data.totalDue}
					</span>
				</td>
				<td class="text-right">
					<span class="text-dark-75 line-height-md d-block pb-2">
						${data.runningBalance}
					</span>
				</td>
			</tr>
		`;
	}
	</script>
@endpush