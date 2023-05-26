<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Collections
                </h3>
            </div>
            
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedPaymentType" name="paymentType" id="paymentType"
                            class="form-control searchable-select"> 
                            <option value="All">All</option>
                            @foreach ($paymentTypes as $paymentType)
                                <option value="{{ $paymentType }}">{{ $paymentType }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Payment Type
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div wire:ignore class="ml-2">
                    <div class="input-group">
                        <select wire:model="selectedFilter" name="status" id="status"
                            class="form-control searchable-select"> 
                            <option value="All">All</option>
                            <option value="principal">Principal</option>
                            <option value="vat">Vat</option>
                            <option value="interest">Interest</option>
                            <option value="penalty">Penalty</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Collection For
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="w-100">
                <div class="input-group">
                    <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Borrower</th>
                                    <th>Payment Type</th>
                                    <th>Collection For</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($collectionTransactions as $collectionTransaction)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($collectionTransaction->collection->customer->file)
                                                    <a href="{{ $collectionTransaction->collection->customer->file->url }}"
                                                        target="_blank" class="img-thumbnail mr-3">
                                                        <img src="{{ $collectionTransaction->collection->customer->file->url }}"
                                                            class="rounded-sm" alt="image"
                                                            style="
                                                        min-width: 40px;
                                                        max-width:40px;
                                                        min-height: 40px;
                                                        max-height:40px;
                                                        object-fit: cover;">
                                                    </a>
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success mr-3">
                                                        <div class="symbol-label text-md">
                                                            {{ getNameInitials($collectionTransaction->collection->customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
												<div>
													<a href="{{ route('borrowers.show', $collectionTransaction->loan->borrower->id) }}"
														class="text-primary line-height-sm d-block">
														{{ $collectionTransaction->collection->customer->name }}
													</a>
													<span
														class="text-sm text-muted">{{ $collectionTransaction->collection->customer->company }}</span>
												</div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $collectionTransaction->payment_type  }}
                                            </span>
                                        </td>

										<td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
												
												@if ($collectionTransaction->referenceParent)
														@switch($collectionTransaction->referenceParent->source_type)
														@case('App\Models\AmortizationSchedule')
															<a href="/loans/{{ $collectionTransaction->loan->id }}?loanTabDisplay=amortizations">
																Amortization Due Date {{ $collectionTransaction->referenceParent->amortizationSchedule->due_date  }}
															</a>
														@break
														@default
															{{ $collectionTransaction->referenceParent->remarks }}
													@endswitch
												@endif
												
												
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($collectionTransaction->amount ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($collectionTransactions, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $collectionTransactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
		
    </div>
</div>

@push('scripts')
<script>
    $('#status').on('change', function (e) {
        @this.set('selectedFilter', e.target.value);
    });
    $('#paymentType').on('change', function (e) {
        @this.set('selectedPaymentType', e.target.value);
    });
</script>
@endpush