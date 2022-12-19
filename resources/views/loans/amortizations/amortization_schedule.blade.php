<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Amortization Schedule
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Due Date</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>VAT</th>
                                <th>Total Payment</th>
                                <th class="text-right">Running Balance</th>
                            </tr>
                        </thead>

                        <tbody class="amortizationSchedules">
                            
                        </tbody>
                    </table>
                    {{-- @if(method_exists($collaterals, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $collaterals->links() }}
                        </div>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>
<div class="w-100 d-flex justify-content-end align-items-center">
    <span class="text-dark d-flex mr-5">
        Submit to {{ $loan->borrower->customer->name }} Statement of Account.
    </span>
    <button class="btn btn-primary">Confirm</button>
</div>
