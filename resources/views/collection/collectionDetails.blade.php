@extends('layouts.admin')

@section('title', 'Collection')

@section('content')

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collection Receipt Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Collection Receipt No.</span>
                                </td>
                                <td>
                                    <a href="">2020-1324-1241</a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Payment Date</span>
                                </td>
                                <td>
                                    12 Dec 2020
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Collected From</span>
                                </td>
                                <td>
                                    <a href="">
                                        Jude Magbanua
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Amount</span>
                                </td>
                                <td>
                                    ₱75,000.00
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Collected By</span>
                                </td>
                                <td>
                                    Mada Luciano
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
@endsection