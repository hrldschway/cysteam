<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Collections
                </h3>
            </div>
            
            <div class="card-toolbar">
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
                            <span class="input-group-text" type="submit">Status
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Borrower</th>
                                    <th>Collection for</th>
                                    <th>Amount</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($borrowers as $borrower)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($borrower->customer->file)
                                                    <a href="{{ $borrower->customer->file->url }}"
                                                        target="_blank" class="img-thumbnail mr-3">
                                                        <img src="{{ $borrower->customer->file->url }}"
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
                                                            {{ getNameInitials($borrower->customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('borrowers.show', $borrower->collectionTransaction->loan->borrower->id) }}"
                                                        class="text-primary line-height-sm d-block">
                                                        {{ $borrower->customer->name }}
                                                    </a>
                                                    <span
                                                        class="text-sm text-muted">{{ $borrower->customer->company }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $borrower->payment_amount_type  }}
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $borrower->amount }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($borrowers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $borrowers->links() }}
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
</script>
@endpush