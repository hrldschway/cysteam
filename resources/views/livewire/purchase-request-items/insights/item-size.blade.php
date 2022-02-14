<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item Sizes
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
                            <th class="pt-0">Size Name</th>
                            <th class="pt-0 text-center">Quantity</th>
                        </thead>
                        <tbody>
                            @foreach ($itemSizes as $itemSize)
                                <tr>
                                    <td>
                                        <span>{{ $itemSize->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span>{{ $itemSize->quantity }}</span>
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