<div class="card card-custom mb-10">
	<div class="card-header flex-wrap">
		<div class="card-title">
			<h3 class="card-label">
				Sales per salespersons the last 4 months
			</h3>
		</div>
	</div>

	<div class="card-body">
		<div class="dataTables_wrapper dt-bootstrap4 no-footer">
			<div class="row">
				<div class="col-md-12">
					<table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
						<thead>
							<tr>
								<th>Salesperson</th>
								<th>Current Month</th>
								<th>Last Month</th>
								<th>Last 2 Months</th>
								<th>Last 3 Months</th>
								<th>Total Sales</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($salesPerSalespersonLast4Months as $salesPerSalespersonLast4Month)
								<tr>
									<td>
										<span class="text-dark-75 line-height-sm d-block pb-2"> {{ $salesPerSalespersonLast4Month->name }} </span>
									</td>
									<td class="text-center">@money($salesPerSalespersonLast4Month->current_month_sales, 'PHP')</td>
									<td class="text-center">@money($salesPerSalespersonLast4Month->last_month_sales, 'PHP')</td>
									<td class="text-center">@money($salesPerSalespersonLast4Month->last_2_months_sales, 'PHP')</td>
									<td class="text-center">@money($salesPerSalespersonLast4Month->last_3_months_sales, 'PHP')</td>
									<td class="text-center">@money($salesPerSalespersonLast4Month->total_sales, 'PHP')</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>