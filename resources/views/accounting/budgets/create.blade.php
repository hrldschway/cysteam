@extends('layouts.admin')

@section('title', 'Create Budget')

@section('content')
	<div class="container">
		<div class="row">
			<div class="col-md-6 offset-md-3">
			<h2>Create New Budget</h2>
			<form method="POST" action="{{ route('budgets.store') }}">
				@csrf
				<div class="form-group">
				<label for="metric">Metric</label>
				<input type="text" class="form-control" id="metric" name="metric">
				</div>
				<div class="form-group">
				<label for="start_date">Start Date</label>
				<input type="date" class="form-control" id="start_date" name="start_date">
				</div>
				<div class="form-group">
				<label for="end_date">End Date</label>
				<input type="date" class="form-control" id="end_date" name="end_date">
				</div>
				<div class="form-group">
				<label for="target_amount">Target Amount</label>
				<input type="number" class="form-control" id="target_amount" name="target_amount">
				</div>
				<button type="submit" class="btn btn-primary">Create</button>
			</form>
			</div>
		</div>
	</div>
@endsection