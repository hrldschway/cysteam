<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Adjustments
            </h3>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <th class="pt-0">Quantity</th>
                            <th class="pt-0 text-center">Adjustment Type</th>
                            <th class="pt-0 text-center">Date</th>
                        </thead>
                        <tbody>
                            @foreach ($inventoryAdjustments as $inventoryAdjustment)
                                <tr>
                                    <td>
                                        <span>{{ $inventoryAdjustment->quantity }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span>{{ $inventoryAdjustment->adjustment_type }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span>{{ date('F j, Y', strtotime($inventoryAdjustment->date)) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>