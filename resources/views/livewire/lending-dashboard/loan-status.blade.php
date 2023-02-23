<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    List of Borrowers
                </h3>
            </div>
            
            <div class="card-toolbar">
                <div wire:ignore class="ml-2">
                    <div class="input-group">
                        <select wire:model="selectedFilter" name="status" id="status"
                            class="form-control searchable-select"> 
                            <option value="All">All</option>
                            <option value="open">Open</option>
                            <option value="fullyPaid">Fully Paid</option>
                            <option value="default">Default</option>
                            <option value="notTaken">Not Taken</option>
                            <option value="processing">Pocessing</option>
                            <option value="rejected">Rejected</option>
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
                                    <th>Loan Status</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($loans as $loan)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        @if ($loan->borrower)
                                                        {{ strToUpper(substr($loan->borrower->company, 0, 3)) }}
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    @if ($loan->borrower)
                                                        <span class="text-md font-weight-bolder">
                                                            {{ $loan->borrower->name }}
                                                        </span>
                                                        @if($loan->borrower->company)
                                                            <span class="text-sm text-muted">
                                                                {{ $loan->borrower->company }}
                                                            </span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $loan->state }}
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

@push('scripts')
<script>
    $('#status').on('change', function (e) {
        @this.set('selectedFilter', e.target.value);
    });
</script>
@endpush