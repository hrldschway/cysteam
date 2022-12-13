@extends('layouts.admin')

@section('title', 'Loan Disclosure Statement and Acknowledgement Receipt')

@section('content')
<!--begin::Card-->
    <div class="card card-custom">
        <div class="card-body">
            <div class="col-md-12 mb-10">
                <h5 class="text-center {{ ENV('RECEIPT_FONT_WEIGHT_BOLDER') }}">
                    Disclosure Statement and Acknowledgement Receipt
                </h5>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <tbody>
                                <tr>
                                    <td class="p-2 border-0">
                                        Customer Number:
                                    </td>
                                    <td class="p-2 border-0">
                                        PSC01757
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0 text-right">
                                        Loan Amount:
                                    </td>
                                    <td class="p-2 border-0 text-right">
                                        @money(100000 ?? 0, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Customer Name:
                                    </td>
                                    <td class="p-2 border-0">
                                        Archie Obando
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Loan Processing Fee:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(1000 ?? 0, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        VAT:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(120 ?? 0, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Insurance:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(120 ?? 0, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Notarial Fee:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(0, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Lawyer's Fee:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(0, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                       
                                    </td>
                                    <td class="p-2 border-0">
                                       
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                      
                                    </td>
                                    <td class="p-2 border-0">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-2 border-0">
                                        Net Proceeds of Loan:
                                    </td>
                                    <td class="p-2 border-0">
                                        @money(98346.67, 'PHP')
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0">
                                    </td>
                                    <td class="p-2 border-0 text-right">
                                        Received By:
                                    </td>
                                    <td class="p-2 border-0 text-right">
                                        Archie Obando
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--end::Card-->

    <!-- begin: Invoice action-->
    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-10">
            <div class="DefaultClass">
                <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i
                        class="icon-xl la la-receipt"></i> Print</button>
            </div>
        </div>
    </div>
    <!-- end: Invoice action-->
@endsection


