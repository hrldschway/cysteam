<div>
    <div class="row">
		<div class="col-md-8">
			<div class="card">
				<div class="card-header">
					<h3>Create Collateral</h3>
				</div>
	
				<div class="card-body">
					
					<div class="form-group row">
						<label for="gender" class="col-md-4 col-form-label text-md-right">Collateral Type:</label>
						
						<div class="col-md-6">
							<select wire:model="collateral_type" class="form-control" data-placeholder="Select collateral type" required>
								<option value=""></option>
								@foreach ($collateralTypes as $collateralType)
									<option value="{{ $collateralType }}">{{ ucwords($collateralType) }}</option>
								@endforeach
							</select>
						
							@error('collateral_type_id')
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
								@enderror
						</div>
					</div>

					@if ($collateral_type == $others)
						<div class="form-group row">
							<label for="product_name" class="col-md-4 col-form-label text-md-right">Product Name:</label>
						
							<div class="col-md-6">
								<input id="product_name" type="text" class="form-control @error('product_name') is-invalid @enderror" name="product_name" placeholder="Product Name" required autofocus>
						
								@error('product_name')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="value" class="col-md-4 col-form-label text-md-right">Value:</label>
						
							<div class="col-md-6">
								<input id="value" type="text" class="form-control @error('value') is-invalid @enderror" name="value" placeholder="Value" required autofocus>
						
								@error('value')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="serial_number" class="col-md-4 col-form-label text-md-right">Serial Number:</label>
						
							<div class="col-md-6">
								<input id="serial_number" type="text" class="form-control @error('serial_number') is-invalid @enderror" name="serial_number" placeholder="Serial Number">
						
								@error('serial_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="model_name" class="col-md-4 col-form-label text-md-right">Model Name:</label>
						
							<div class="col-md-6">
								<input id="model_name" type="text" class="form-control @error('model_name') is-invalid @enderror" name="model_name" placeholder="Model Name">
						
								@error('model_name')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="model_number" class="col-md-4 col-form-label text-md-right">Model Number:</label>
						
							<div class="col-md-6">
								<input id="model_number" type="text" class="form-control @error('model_number') is-invalid @enderror" name="model_number" placeholder="Model Number">
						
								@error('model_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						  
						<div class="form-group row">
							<label class="col-md-4 col-form-label text-md-right">Manufactured Date:</label>
						
							<div class="col-md-6">
								<div class="input-group date">
									<input type="text" class="form-control datepicker @error('manufactured_date') is-invalid @enderror" name="manufactured_date" readonly placeholder="Select date"/>
									<div class="input-group-append">
										<span class="input-group-text">
											<i class="la la-calendar-check-o"></i>
										</span>
									</div>
						
									@error('manufactured_date')
										<span class="invalid-feedback" role="alert">
											<strong>{{ $message }}</strong>
										</span>
									@enderror
								</div>
							</div>
						</div>
						
						<div class="form-group row">
							<label for="condition" class="col-md-4 col-form-label text-md-right">Condition:</label>
						
							<div class="col-md-6">
								<select name="condition" class="form-control searchable-select" id="condition" data-placeholder="Select a pay type.">
									@foreach ($conditions as $condition)
										<option value="{{ $condition }}" {{ (isset($collateral) && $collateral->condition == $condition ? 'selected' : null) }}>{{ ucwords($condition) }}</option>
									@endforeach
								</select>
						
								@error('condition')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>
						
							<div class="col-md-6">
								<textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $collateral->description ?? null) }}</textarea>
						
								@error('description')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								@enderror
							</div>
						</div>
	
						<div class="form-group row mb-0">
							<div class="col-md-6 offset-md-4 d-flex justify-content-end">
								<button type="submit" class="btn btn-primary btn-app-create">
									Add
								</button>
							</div>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>