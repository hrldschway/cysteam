<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Settings
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Is Salesperson Customers</span>
                                            </td>
                                            <td>
                                                <span class="switch switch-success switch-sm">
                                                    <label>
                                                        <input wire:model="is_salesperson_customers" type="checkbox" checked="checked" name="select"/>
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Is Salesperson Items</span>
                                            </td>
                                            <td>
                                                <span class="switch switch-success switch-sm">
                                                    <label>
                                                        <input wire:model="is_salesperson_items" type="checkbox" checked="checked" name="select"/>
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Use Salesperson Discount</span>
                                            </td>
                                            <td>
                                                <span class="switch switch-success switch-sm">
                                                    <label>
                                                        <input wire:model="use_salesperson_discount" type="checkbox" checked="checked" name="select"/>
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> For App Booking</span>
                                            </td>
                                            <td>
                                                <span class="switch switch-success switch-sm">
                                                    <label>
                                                        <input wire:model="is_for_booking" type="checkbox" checked="checked" name="select"/>
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                                <!--end: Datatable-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
</div>