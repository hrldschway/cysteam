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
						
						<div wire:ignore class="col-md-6">
							<select wire:model.lazy="collateral_type" id="collateralType" class="form-control searchable-select" required>
									<option value="">Select a collateral type</option>
								@foreach ($collateralTypes as $collateralType)
									<option value="{{ $collateralType }}">{{ ucwords($collateralType) }}</option>
								@endforeach
							</select>
						
							@error('collateral_type')
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
							@enderror
						</div>
					</div>

					@if ($collateral_type == 'Others')
						<div class="form-group row">
							<label for="product_name" class="col-md-4 col-form-label text-md-right">Product Name:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="product_name" type="text" class="form-control @error('product_name') is-invalid @enderror" placeholder="Enter product name" autofocus>
						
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
								<input wire:model.lazy="value" type="text" class="form-control @error('value') is-invalid @enderror" placeholder="Enter value" autofocus>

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
								<input wire:model.lazy="serial_number" type="text" class="form-control @error('serial_number') is-invalid @enderror" placeholder="Enter serial number" autofocus>
						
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
								<input wire:model.lazy="model_name" type="text" class="form-control @error('model_name') is-invalid @enderror" placeholder="Enter model name" autofocus>
						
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
								<input wire:model.lazy="model_number" type="text" class="form-control @error('model_number') is-invalid @enderror" placeholder="Enter model number" autofocus>
						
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
									<input wire:model.lazy="manufactured_date" type="date" class="form-control datepicker @error('manufactured_date') is-invalid @enderror"/>
						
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
								<select wire:model="condition" value="EXCELLENT" id="collateralCondition" class="form-control searchable-select" required>
										<option value="">Select a condition</option>
									@foreach ($conditions as $condition)
										<option value="{{ $condition }}">{{ ucwords($condition) }}</option>
									@endforeach
								</select>
								<div class="mt-1" style="line-height: 12px"	>
                    				<i class="text-muted text-xs mt-2">
										"EXCELLENT" is the default condition. 
										Please update the product condition accordingly.
									</i>
								</div>
						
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
								<textarea wire:model.lazy="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3"></textarea>
						
								@error('description')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								@enderror
							</div>
						</div>
					@endif

					@if ($collateral_type == 'ATM')
						<div class="form-group row">
							<label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="bank" type="text" class="form-control @error('bank') is-invalid @enderror" placeholder="Enter bank" autofocus>
						
								@error('bank')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="account_name" class="col-md-4 col-form-label text-md-right">Account Name:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="account_name" type="text" class="form-control @error('account_name') is-invalid @enderror" placeholder="Enter title number" autofocus>
						
								@error('account_name')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>

						<div class="form-group row">
							<label for="account_number" class="col-md-4 col-form-label text-md-right">Account Number:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="account_number" type="text" class="form-control @error('account_number') is-invalid @enderror" placeholder="Enter title number" autofocus>
						
								@error('account_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="account_type" class="col-md-4 col-form-label text-md-right">Account Type:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="account_type" type="text" class="form-control @error('account_type') is-invalid @enderror" placeholder="Enter account type" autofocus>
						
								@error('account_type')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="card_number" class="col-md-4 col-form-label text-md-right">Card Number:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="card_number" type="text" class="form-control @error('card_number') is-invalid @enderror" placeholder="Enter card number" autofocus>
						
								@error('card_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label class="col-md-4 col-form-label text-md-right">Expiration Date:</label>
						
							<div class="col-md-6">
								<div class="input-group date">
									<input wire:model.lazy="expiration_date" type="date" class="form-control datepicker @error('expiration_date') is-invalid @enderror"/>
						
									@error('expiration_date')
										<span class="invalid-feedback" role="alert">
											<strong>{{ $message }}</strong>
										</span>
									@enderror
								</div>
							</div>
						</div>

						<div class="form-group row">
							<label for="pin" class="col-md-4 col-form-label text-md-right">Pin:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="pin" type="text" class="form-control @error('pin') is-invalid @enderror" placeholder="Enter pin" autofocus>
						
								@error('pin')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>

						<div class="form-group row">
							<label for="value" class="col-md-4 col-form-label text-md-right">Value:</label>

							<div class="col-md-6">
								<input wire:model.lazy="value" type="text" class="form-control @error('value') is-invalid @enderror" placeholder="Enter value" autofocus>

								@error('value')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
									@enderror
							</div>
						</div>
					@endif

					@if ($collateral_type == 'PDC')
						<div class="form-group row">
							<label for="pdc_bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="pdc_bank" type="text" class="form-control @error('pdc_bank') is-invalid @enderror" placeholder="Enter pdc_bank" autofocus>
						
								@error('pdc_bank')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="pdc_account_name" class="col-md-4 col-form-label text-md-right">Account Name:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="pdc_account_name" type="text" class="form-control @error('pdc_account_name') is-invalid @enderror" placeholder="Enter title number" autofocus>
						
								@error('pdc_account_name')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>

						<div class="form-group row">
							<label for="pdc_account_number" class="col-md-4 col-form-label text-md-right">Account Number:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="pdc_account_number" type="text" class="form-control @error('pdc_account_number') is-invalid @enderror" placeholder="Enter title number" autofocus>
						
								@error('pdc_account_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="check_number" class="col-md-4 col-form-label text-md-right">Check Number:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="check_number" type="text" class="form-control @error('check_number') is-invalid @enderror" placeholder="Enter check number" autofocus>
						
								@error('check_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>

						<div class="form-group row">
							<label for="value" class="col-md-4 col-form-label text-md-right">Value:</label>

							<div class="col-md-6">
								<input wire:model.lazy="value" type="text" class="form-control @error('value') is-invalid @enderror" placeholder="Enter value" autofocus>

								@error('value')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
									@enderror
							</div>
						</div>
					@endif

					@if ($collateral_type == 'Land Title')
						<div class="form-group row">
							<label for="owner" class="col-md-4 col-form-label text-md-right">Owner:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="owner" type="text" class="form-control @error('owner') is-invalid @enderror" placeholder="Enter owner" autofocus>
						
								@error('owner')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="title_number" class="col-md-4 col-form-label text-md-right">Title Number:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="title_number" type="text" class="form-control @error('title_number') is-invalid @enderror" placeholder="Enter account name" autofocus>
						
								@error('title_number')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="lot_area" class="col-md-4 col-form-label text-md-right">Lot Area:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="lot_area" type="text" class="form-control @error('lot_area') is-invalid @enderror" placeholder="Enter account number" autofocus>
						
								@error('lot_area')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="location" class="col-md-4 col-form-label text-md-right">Location:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="location" type="text" class="form-control @error('location') is-invalid @enderror" placeholder="Enter location" autofocus>
						
								@error('location')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>
						
						<div class="form-group row">
							<label for="zonal_valuation" class="col-md-4 col-form-label text-md-right">Zonal Valuation:</label>
						
							<div class="col-md-6">
								<input wire:model.lazy="zonal_valuation" type="text" class="form-control @error('zonal_valuation') is-invalid @enderror" placeholder="Enter zonal valuation" autofocus>
						
								@error('zonal_valuation')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
								 @enderror
							</div>
						</div>

						<div class="form-group row">
							<label for="value" class="col-md-4 col-form-label text-md-right">Value:</label>

							<div class="col-md-6">
								<input wire:model.lazy="value" type="text" class="form-control @error('value') is-invalid @enderror" placeholder="Enter value" autofocus>

								@error('value')
									<span class="invalid-feedback" role="alert">
										<strong>{{ $message }}</strong>
									</span>
									@enderror
							</div>
						</div>
					@endif
					
					<div class="form-group row mb-0">
						<div class="col-md-6 offset-md-4 d-flex justify-content-end">
							<button wire:click="store()" type="submit" class="btn btn-primary btn-app-create">
								Add
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#collateralType').on('change', function(e) {
                @this.set('collateral_type', e.target.value);
            });

            $('#collateralCondition').on('change', function(e) {
                @this.set('condition', e.target.value);
            });
        });
    </script>
@endpush