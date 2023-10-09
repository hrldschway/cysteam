<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Withdrawal Group Details
                </h3>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Name</span>
                                    </td>
                                    <td>
                                        {{ $inventoryWithdrawalGroup->name }} 
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Amount</span>
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawalGroup->total_amount ?? 0, 'PHP')
                                    </td>
                                </tr>
    
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Sales</span>
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawalGroup->total_sales ?? 0, 'PHP')
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @livewire('inventory-withdrawal-groups.inventory-withdrawals.index', ['inventoryWithdrawalGroupId' => $inventoryWithdrawalGroup->id])
</div>
