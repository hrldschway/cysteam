<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Receivables
                </h3>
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
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Borrower</th>
                                    <th>Principal Amount</th>
                                    <th>Interest</th>
                                    <th>Vat</th>
                                    <th>Total Amount</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($loans as $loan)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($loan->collection->customer->file)
                                                    <a href="{{ $loan->collection->customer->file->url }}"
                                                        target="_blank" class="img-thumbnail mr-3">
                                                        <img src="{{ $loan->collection->customer->file->url }}"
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
                                                            {{ getNameInitials($loan->collection->customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                    <div>
                                                        <a href="{{ route('borrowers.show', $loan->id) }}"
                                                            class="text-primary line-height-sm d-block">
                                                            {{ $loan->collection->customer->name }}
                                                        </a>
                                                        <span
                                                            class="text-sm text-muted">{{ $loan->collection->customer->company }}</span>
                                                    </div>
                                            </div>
                                        </td>
    
                                        @php
                                            $amortizationSchedule = App\Models\AmortizationSchedule::find($loan->source_id);
                                        @endphp
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($amortizationSchedule->principal_amount ?? 0, 'PHP')
                                                {{-- {{ $amortizationSchedule->principal_amount }} --}}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($amortizationSchedule->interest ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($amortizationSchedule->vat ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($amortizationSchedule->total_payment ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($loans, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loans->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>