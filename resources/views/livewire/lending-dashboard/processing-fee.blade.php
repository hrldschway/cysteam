<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Loan Processing Fee
                </h3>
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
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Date Created</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($processingFees as $processingFee)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($processingFee->loan->borrower->customer->file)
                                                    <a href="{{ $processingFee->loan->borrower->customer->file->url }}"
                                                        target="_blank" class="img-thumbnail mr-3">
                                                        <img src="{{ $processingFee->loan->borrower->customer->file->url }}"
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
                                                            {{ getNameInitials($processingFee->loan->borrower->customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                    <div>
                                                        <a href="{{ route('borrowers.show', $processingFee->id) }}"
                                                            class="text-primary line-height-sm d-block">
                                                            {{ $processingFee->loan->borrower->customer->name }}
                                                        </a>
                                                        <span
                                                            class="text-sm text-muted">{{ $processingFee->loan->borrower->customer->company }}</span>
                                                    </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $processingFee->description }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($processingFee->amount ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $processingFee->created_at }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($processingFees, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $processingFees->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>