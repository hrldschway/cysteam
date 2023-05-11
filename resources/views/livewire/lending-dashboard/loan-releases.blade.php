<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Loan Release
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100">
                        <div class="form-group mb-0">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Borrower</th>
                                    <th>Loan Number</th>
                                    <th>Release Amount</th>
                                    <th>Release Date</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($loanReleases as $loanRelease)
                                    <tr>
                                        <td class="text-left whitespace-no-wrap line-height-md d-flex align-items-center">
                                            @if ($loanRelease->loan->borrower->image)
                                                <a href="{{ $loanRelease->loan->borrower->image }}"
                                                    target="_blank" class="img-thumbnail mr-3">
                                                    <img src="{{ $loanRelease->loan->borrower->image }}"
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
                                                        {{ getNameInitials($loanRelease->personnel_name) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('loans.show', $loanRelease->loan_id) }}"
                                                    class="text-primary line-height-sm d-block">
                                                    {{ $loanRelease->personnel_name }}
                                                </a>
                                                <span
                                                    class="text-sm text-muted">{{ $loanRelease->company }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $loanRelease->loan->loan_number  }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($loanRelease->recommended_amount, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $loanRelease->released_date ? date('F j, Y', strtotime($loanRelease->released_date)) : $loanRelease->released_date }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($loanReleases, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loanReleases->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>