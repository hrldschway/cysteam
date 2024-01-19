<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Notification
                </h3>
            </div>
        </div>
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <div class="d-flex mb-4">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="lowStock" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Low Stock</label>
                                </div>
                                <div class="d-flex mb-4">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="expiration" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Expiration</label>
                                </div>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
