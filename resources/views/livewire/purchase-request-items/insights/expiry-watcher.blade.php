<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expiry Watcher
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
                            <th class="pt-0">Lot Number</th>
                            <th class="pt-0 text-center">Expiration Date</th>
                        </thead>
                        <tbody>
                            @foreach ($expiryWatchers as $expiryWatcher)
                                <tr>
                                    <td>
                                        <span>{{ $expiryWatcher->quantity }}</span>
                                    </td>
                                    <td>
                                        <span>{{ $expiryWatcher->lot_number }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span>{{ date('F j, Y', strtotime($expiryWatcher->expiration_at)) }}</span>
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