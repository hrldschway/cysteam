<div class="col-md-12">
    <div class="card card-custom mb-10 row">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
            <div class="card-toolbar">
                @if ($pettyCash->remaining_amount > 0)
                    <a href="{{ route('pettyCashDisbursements.create', $pettyCash->id) }}" class="ml-3 btn btn-primary">
                        <i class="icon-xl la la-plus" text-success mr-5></i>Add Petty Cash Disbursement
                    </a>
                @endif
            </div>
        </div>

        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Petty Cash Disbursements
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="all">All</option>
                            <option value="liquidated">Liquidated</option>
                            <option value="unliquidated">Unliquidated</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($pettyCashDisbursements->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="40%">Supplier</th>
                                        <th>Account Title</th>
                                        <th>Amount</th>
                                        <th>Particulars</th>
                                        <th>Series Id</th>
                                        <th>Date Created</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($pettyCashDisbursements as $pettyCashDisbursement)
                                        <tr @if ($pettyCashDisbursement->is_liquidated == true)
                                            class="table-secondary"
                                        @endif>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('suppliers.show', $pettyCashDisbursement->supplier->id) }}">
                                                        {{ $pettyCashDisbursement->supplier->name }}
                                                    </a>
                                                </div>
                                            </td>
        
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('accountTitles.show', $pettyCashDisbursement->accountTitle->id) }}">
                                                        {{ $pettyCashDisbursement->accountTitle->name }}
                                                    </a>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @money($pettyCashDisbursement->amount ?? 0, 'PHP')
                                                </div>
                                            </td>
        
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ $pettyCashDisbursement->particulars }}
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($pettyCashDisbursement->liquidation)
                                                        {{ $pettyCashDisbursement->liquidation->series_id }}
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ Carbon\Carbon::parse($pettyCashDisbursement->created_at)->format('F j, Y') }}
                                                </div>
                                            </td>
        
                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
        
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('pettyCashDisbursements.show', [$pettyCash->id, $pettyCashDisbursement->id]) }}" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>
        
                                                            @if (!$pettyCash->is_submitted && !$pettyCashDisbursement->liquidation->payableTransaction)
                                                                <li class="navi-item">
                                                                    <a href="{{ route('pettyCashDisbursements.edit', [$pettyCash->id, $pettyCashDisbursement->id]) }}" class="navi-link">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>
        
                                                                <li wire:ignore class="navi-item">
                                                                    <form action="{{ route('pettyCashDisbursements.destroy', [$pettyCash->id, $pettyCashDisbursement->id]) }}"
                                                                        method="post">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <a class="btn-delete-petty-cash navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                            <span class="navi-text">Delete</span>
                                                                        </a>
                                                                    </form>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <div class="d-flex justify-content-center">
                                {{ $pettyCashDisbursements->links() }}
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
        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-petty-cash').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Petty Cash!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush