@extends('layouts.admin_nobread')

@section('title', "Receipt's Details")

@section('content')

<div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end">
    <!--begin::Button-->
        <a href="#" class="btn btn-primary font-weight-bolder no-printme m-1">
            Create Delivery
        </a>
        <a href="#" class="btn btn-primary font-weight-bolder no-printme m-1">
            View Delivery
        </a>

    <a href="#" class="btn btn-primary font-weight-bolder no-printme m-1">
        Details
    </a>

    <a href="#" class="btn btn-white font-weight-bolder no-printme m-1">
        View Documents
    </a>
    <!--end::Button-->
</div>

<!--begin::Card-->
<div class="card card-custom">
    <div class="card-body">
        <!-- begin: Invoice-->
        <div class="d-flex align-items-center">
            <div>
                <img src="{{ env("COMPANY_RECEIPT_LOGO") }}" alt="" style="height: 100px">
            </div>
    
            <div class="printme" style="margin-left: 220px">
                <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">ANH TRADING</h1>
                <h1 class="text-center" style="font-weight: 600;">SALES INVOICE</h1>
            </div>
        </div>

        <div class="d-flex flex-col align-items-end">
            <div class="col-3">
                <span class="text-left font-weight-bold" style="font-size: 1.6rem">SI No.: 000-<span class="text-danger">0008962</span></span><br/>
                <span class="text-left" style="font-size: 1.6rem">SI Date: 03/16/2021</span>
            </div>
        </div>

        <div class="d-flex justify-content-around">
            <div class="border border-dark rounded-md p-5 mr-2" style="height: 8rem; width: 50rem;">
                <span class="font-weight-bold text-xl">OFFICE ADDRESS:</span>
                <p>Hagedorn Road, BRGY. SAN PEDRO, PUERTO PRINCESA CITY, PALAWAN</p>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 8rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-2 text-left text-dark">Ship to:</span>
                    <span class="col-9 text-left ml-10">sprintydigital</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-left text-dark">Remarks:</span>
                    <span class="col-9 text-left ml-10">Sample Remarks</span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-around mt-4">
            <div class="d-flex flex-col justify-content-around border border-dark rounded-md p-5 mr-2" style="height: 13rem; width: 50rem;">
                <div class="d-flex">
                    <span class="col-2 text-dark">Sold to:</span>
                    <span class="col-9 text-left ml-10">sprintydigital</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-dark">TIN:</span>
                    <span class="col-9 text-left ml-10">123456789</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-dark">Address:</span>
                    <span class="col-9 text-left ml-10">Princeville Subd. BGY. Sta. Monica, Puerto Princesa City, Palawan</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-dark text-nowrap">Billing Address:</span>
                    <span class="col-9 text-left ml-10">Princeville Subd. BGY. Sta. Monica, Puerto Princesa City, Palawan</span>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-col border border-dark rounded-md p-5 ml-2" style="height: 13rem; width: 50rem">
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Contact No.:</span>
                    <span class="col-9 text-left ml-10">09091948536</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Delivery Sched:</span>
                    <span class="col-9 text-left ml-10">04/07/2021</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">PO No.:</span>
                    <span class="col-9 text-left ml-10">1011-12345</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Delivery Date:</span>
                    <span class="col-9 text-left ml-10">05/07/2021</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Bill Terms:</span>
                    <span class="col-9 text-left ml-10">30 Days</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Salesman:</span>
                    <span class="col-9 text-left ml-10">Herald Jude Magbanua</span>
                </div>
                <div class="d-flex">
                    <span class="col-2 text-nowrap">Bill Collector:</span>
                    <span class="col-9 text-left ml-10">Chloe Grace Moretz</span>
                </div>
            </div>
        </div>

        <div class="col-12 border border-dark mt-4 rounded">
            <table class="table">
                <thead>
                  <tr>
                    <th class="text-left">Item Code</th>
                    <th class="text-center">Product Description</th>
                    <th class="text-center">UOM</th>
                    <th class="text-center">Quantity shipped</th>
                    <th class="text-center">Unit Price</th>
                    <th class="text-center">Discount</th>
                    <th class="text-right">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-left">PO249</td>
                    <td class="text-center">KEIKO CREAM LOOPS STRAWBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">46,234.00</td>
                  </tr>
                  <tr>
                    <td>PO250</td>
                    <td class="text-center">KEIKO CREAM LOOPS CRANBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">34,873.00</td>
                  </tr>
                  <tr>
                    <td>PO251</td>
                    <td class="text-center">KEIKO CREAM LOOPS BLUEBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">37,000.00</td>
                  </tr>
                  <tr>
                    <td class="text-left">PO249</td>
                    <td class="text-center">KEIKO CREAM LOOPS STRAWBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">46,234.00</td>
                  </tr>
                  <tr>
                    <td>PO250</td>
                    <td class="text-center">KEIKO CREAM LOOPS CRANBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">34,873.00</td>
                  </tr>
                  <tr>
                    <td>PO251</td>
                    <td class="text-center">KEIKO CREAM LOOPS BLUEBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">37,000.00</td>
                  </tr>
                  <tr>
                    <td class="text-left">PO249</td>
                    <td class="text-center">KEIKO CREAM LOOPS STRAWBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">46,234.00</td>
                  </tr>
                  <tr>
                    <td>PO250</td>
                    <td class="text-center">KEIKO CREAM LOOPS CRANBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">34,873.00</td>
                  </tr>
                  <tr>
                    <td>PO251</td>
                    <td class="text-center">KEIKO CREAM LOOPS BLUEBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">37,000.00</td>
                  </tr>
                  <tr>
                    <td class="text-left">PO249</td>
                    <td class="text-center">KEIKO CREAM LOOPS STRAWBERRY CREAM</td>
                    <td class="text-center">Case</td>
                    <td class="text-center">46</td>
                    <td class="text-center">565.00</td>
                    <td class="text-center"></td>
                    <td class="text-right">46,234.00</td>
                  </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start">
            <div class="mt-4 d-flex flex-col mr-4">
                <div class="d-flex flex-col justify-content-around border border-dark rounded-md p-3" style="width: 17rem; height: 17rem">
                    <span class="text-center text-lg font-weight-bold">AUTHORIZED SIGNATURES</span>
                    <span class="border-top border-dark text-center font-medium">ENTRANCE</span>
                    <span class="border-top border-dark text-center font-medium">WAREHOUSE</span>
                    <span class="border-top border-dark text-center font-medium">DISTRIBUTION</span>
                </div>
                <div class="d-flex flex-col mt-4">
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">WHITE</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Collection Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">PINK</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Customer Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">BLUE</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Accounting Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">GREEN</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Finance Copy</span>
                    </div>
                    <div class="d-flex justify-content-start">
                        <span class="text-dark text-sm font-medium col-4 text-left">YELLOW</span>
                        <span class="text-dark text-sm font-medium col-9 text-left">- Distribution Copy</span>
                    </div>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4 p-3 text-center mr-4" style="height: 25rem; width: 27rem">
                <span class="text-center w-100 text-lg font-weight-bold">TERMS & CONDITIONS</span>
                <div class="border-bottom border-dark w-100 mt-3"></div>
                <p class="mt-3 text-lg">
                    It is undestood that seller (trustor) retains full legal ownership of the above goods until buyer 
                    (trustee) agrees to effect full payment at the seller's business address and to pay penalty of 5% 
                    per month on all overdue accounts in accordance with the terms of payment stated herein plus all the 
                    incidental cost of collection (10%) and attorney's fees and other damages (25%) venue of any legal 
                    action is vested in the proper courts of Puerto Princesa City.
                </p>
            </div>
            <div class="d-flex flex-col mr-4">
                <div class="border border-dark rounded-md text-center mt-4 p-3 d-flex flex-col" style="width: 17rem; height: 20rem">
                    <span class="text-center w-100 text-md font-weight-bold">
                        RECEIVED THE ABOVE MERCHANDISE IN GOOD ORDER & CONDITION
                    </span>
                    <span class="border-top border-dark pt-1 mt-12">
                        PRINTED NAME & SIGNATURE OF AUTHORIZED RECIPENT
                    </span>
                    <span class="border-top border-dark pt-1 mt-12">
                        DATE RECEIVED
                    </span>
                </div>
                <div class="border border-dark rounded-sm mt-4 d-flex justify-content-between p-4">
                    <span class="text-lg font-weight-bold">REF. NO.:</span>
                    <span class="text-lg">8962-A</span>
                </div>
            </div>
            <div class="border border-dark rounded-md mt-4" style="width: 24rem; height: 25rem;">
                <table class="table">
                    <div class="text-center my-1">
                        <span class="font-weight-bold text-center text-lg">SI SUMMARY</span>
                    </div>
                    <tbody>
                      <tr>
                        <td class="text-left">Gross Amount</td>
                        <td class="text-right">190,731.60</td>
                      </tr>

                      <tr>
                        <td class="text-left">Less: Discount</td>
                        <td class="text-right"></td>
                      </tr>

                      <tr>
                        <td class="text-left">VAT Sale</td>
                        <td class="text-right">170,296.07</td>
                      </tr>

                      <tr>
                        <td class="text-left">VAT Exempt Sale</td>
                        <td class="text-right"></td>
                      </tr>
                      
                      <tr>
                        <td class="text-left">Zero-Rated Sale</td>
                        <td class="text-right"></td>
                      </tr>

                      <tr>
                        <td class="text-left">VAT Amount</td>
                        <td class="text-right">20,435.53</td>
                      </tr>
                      
                      <div>
                        <td class="text-left font-weight-bold text-lg">Total Amount</td>
                        <td class="text-right">190,731.60</td>
                      </div>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center mt-10">
            <span class="text-lg text-dark">
                "THIS SALES INVOICE SHALL BE VALID FOR FIVE (5) YEARS FROM THE DATE OF ATP"
            </span>
        </div>

        <!-- end: Invoice-->
    </div>
</div>
<!--end::Card-->

        <!-- begin: Invoice action-->
        <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
            <div class="col-md-10">
                <div class="">
                    <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
                </div>
            </div>
        </div>
        <!-- end: Invoice action-->
@endsection
