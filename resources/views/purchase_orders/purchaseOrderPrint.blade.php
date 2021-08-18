@extends('layouts.admin')

@section('title', 'Purchase Order Report')

@section('breadcrumb-items')
<div class="flex no-printme">
  <li class="breadcrumb-item">
    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="text-primary">Purchase Order Details</a>
  </li>
  <li class="breadcrumb-item">
    <a class="text-muted">Print Purchase Order</a>
  </li>
</div>
@endsection

@section('content')
<div>
  <div class="card card-custom">
    <div class="card-body">
      <!-- begin: Invoice-->
      <div class="d-flex align-items-center justify-content-between printme">
        <div style="height: 200px; width: 200px">
          <img src="@if($companyLogo && $companyLogo->content){{ $companyLogo->content }}@endif">
        </div>
        <div>
          <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">Purchase Order</h1>
        </div>
      </div>
      <div class="d-flex justify-content-between p-2">
        <div class="d-flex justify-content-between">
          <div class=" d-flex justify-content-between">
            <div class="d-flex flex-col justify-content-between">
              <span class="text-left font-weight-bold text-xl">Address:</span>
              <span class="text-left font-weight-bold text-xl">Tel No:</span>
              <span class="text-left font-weight-bold text-xl">Mobile No:</span>
              <span class="text-left font-weight-bold text-xl">Email Address:</span>
            </div>

            <div class="d-flex flex-col justify-content-between">
              <span class="text-left text-xl ml-5">{{ companyDetails('ADDRESS') }}</span>
              <span class="text-left text-xl ml-5">{{ companyDetails('TELEPHONE_NO') }}</span>
              <span class="text-left text-xl ml-5">{{ companyDetails('MOBILE_NO') }}</span>
              <span class="text-left text-xl ml-5">{{ companyDetails('EMAIL') }}</span>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-between">
          <div class=" d-flex justify-content-between">
            <div class="d-flex flex-col justify-content-between">
              <span class="text-left font-weight-bold text-xl">Purchase Order No:</span>
              <span class="text-left font-weight-bold text-xl">Name:</span>
              <span class="text-left font-weight-bold text-xl">Terms:</span>
            </div>

            <div class="d-flex flex-col justify-content-between">
              <span class="text-left text-xl ml-5">{{ $purchaseOrder->purchase_order_no }}</span>
              <span class="text-left text-xl ml-5">{{ $purchaseOrder->name }}</span>
              <span class="text-left text-xl ml-5">{{ $purchaseOrder->terms }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-5">
        <span class="text-xl font-medium">Vendor</span>
        <div class="d-flex justify-content-between">
          <div class=" d-flex justify-content-between">
            <div class="d-flex flex-col justify-content-between">
              <span class="text-left font-weight-bold text-xl">Company Name:</span>
              <span class="text-left font-weight-bold text-xl">Address:</span>
              <span class="text-left font-weight-bold text-xl">Phone Number:</span>
            </div>

            <div class="d-flex flex-col justify-content-between">
              <span class="text-left text-xl ml-5">
                @if($purchaseOrder->supplier && $purchaseOrder->supplier->name)
                {{ $purchaseOrder->supplier->name }}
                @endif
              </span>
              <span class="text-left text-xl ml-5">
                @if($purchaseOrder->supplier && $purchaseOrder->supplier->address)
                {{ $purchaseOrder->supplier->address }}
                @endif
              </span>
              <span class="text-left text-xl ml-5">
                @if($purchaseOrder->supplier && $purchaseOrder->supplier->contacts)
                {{ $purchaseOrder->supplier->contacts }}
                @endif
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 mt-5">
        <table class="table">
          <thead>
            <tr>
              <th class="text-center">Quantity</th>
              <th class="text-center">UOM</th>
              <th class="text-center">Description</th>
              <th class="text-center">Unit Price</th>
              <th class="text-center">Discount Rate</th>
              <th class="text-center">Discount</th>
              <th class="text-center">Discounted Price</th>
              <th class="text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
            <tr>
              <td class="text-center">
                  @foreach($purchaseOrderItem->sizes as $size)
                      <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                          {{ $size->pivot->total }}
                      </span>
                  @endforeach

                  @if($purchaseOrderItem->piece_quantity)
                      <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                          {{ $purchaseOrderItem->piece_quantity }}
                      </span>
                  @endif
              </td>
              
              <td>
                  @foreach($purchaseOrderItem->sizes as $size)
                  <span class="text-dark-75 line-height-sm d-block">
                    <span class="form-control border-0 flex-fill">
                      {{ $size->unit_of_measurement }}
                    </span>
                  </span>
                  @endforeach

                  @if($purchaseOrderItem->piece_quantity)
                  <span class="text-dark-75 line-height-sm d-block">
                    <span class="form-control border-0 flex-fill">
                      PC
                    </span>
                  </span>
                  @endif
              </td>

              <td>
                  <div class="d-flex align-items-center">
                    <div class="ml-3">
                      <span class="text-dark-75 line-height-sm d-block pb-1">
                        {{ $purchaseOrderItem->receiptEntry->item->name }}
                        </a>
                      </span>
                      @if($purchaseOrderItem->receiptEntry->item->brand)
                      <span class="label label-sm label-light-gray label-inline text-truncate">
                        {{ object_get($purchaseOrderItem->receiptEntry->item->brand, 'name', null) }}
                      </span>
                      @endif
                    </div>
                  </div>
              </td>
              <td class="text-center">
                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                      @money($purchaseOrderItem->price ?? 0, 'PHP')
                  </span>
              </td>
              <td class="text-center">
                  @php
                      $discountedPrice = $purchaseOrderItem->price;
                      if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                          foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                              if ($supplierItemDiscount->is_percentage) {
                                  $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                                  echo "Less $supplierItemDiscount->discount%: &nbsp; &nbsp; &nbsp; ₱" . number_format($discountedPrice, 4) ." <br>";
                              }else{
                                  $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                  echo "Less $supplierItemDiscount->discount: &nbsp; &nbsp; &nbsp; ₱"
                                  . number_format($discountedPrice, 4);
                              }
                          }
                      }
                  @endphp
              </td>
              <td class="text-center">
                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                      @money( $purchaseOrderItem->discount ?? 0, 'PHP')
                  </span>
              </td>
              <td class="text-center">
                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                      @money($purchaseOrderItem->discounted_price ?? 0, 'PHP')
                  </span>
              </td>
              <td class="text-center">
                  <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                      @if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts))
                      @php
                          $discountedPrice = $purchaseOrderItem->price;
                          foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                              if ($supplierItemDiscount->is_percentage) {
                                  $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                              }else{
                                  $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                              }
                          }
                          foreach ($purchaseOrderItem->sizes as $size) {
                              echo "₱" . round($discountedPrice * $size->total_quantity, 2);
                          }

                          if ($purchaseOrderItem->piece_quantity) {
                              echo "₱" . round($discountedPrice * $purchaseOrderItem->piece_quantity, 2);
                          }
                      @endphp
                      @else
                          @foreach($purchaseOrderItem->sizes as $size)
                              @money($purchaseOrderItem->discounted_price * $size->total_quantity ?? 0, 'PHP')
                          @endforeach

                          @if($purchaseOrderItem->piece_quantity)
                              @money($purchaseOrderItem->discounted_price * $purchaseOrderItem->piece_quantity , 'PHP')
                          @endif
                      @endif
                  </span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="d-flex justify-content-end align-items-center mt-5 mr-10">
          <div class="d-flex p-2 border-top border-dark">
              <h4 class="text-xl font-weight-bold">Total:</h4>
              <h4 class="text-xl ml-5">@money($purchaseOrder->total_amount ?? 0, 'PHP')</h4>
          </div>
      </div>
      <!-- end: Invoice-->
      <table class="border border-dark rounded" style="width: 400px">
          <tr class="text-center">
              <th>Notes and Instructions:</th>
          </tr>
          <tr class="border border-dark rounded" style="height: 100px">
              <td></td>
          </tr>
      </table>
      <div class="mt-20">
          <table class="w-100 text-center">
              <tr>
                  <td class="w-25">
                      <p class="font-weight-bold"><u>Requested By</u></p>
                      <p>
                          {{ companyDetails('REQUESTED_BY') }}
                      </p>
                  </td>
                  <td class="w-25">
                      <p class="font-weight-bold"><u>Prepared By</u></p>
                      <p>
                          {{ companyDetails('PREPARED_BY') }}
                      </p>
                  </td>
                  <td class="w-25">
                      <p class="font-weight-bold"><u>Checked By</u></p>
                      <p>
                          {{ companyDetails('CHECKED_BY') }}
                      </p>
                  </td>
                  <td class="w-25">
                      <div>
                      <p class="font-weight-bold"><u>Approved By</u></p>
                      <p>
                          {{ companyDetails('APPROVED_BY') }}
                      </p>
                  </td>
              </tr>
          </table>
      </div>
    </div>
  </div>
</div>
<!--end::Card-->
<!-- begin: Invoice action-->
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
  <div class="col-md-12">
    <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();"><i
        class="icon-xl la la-receipt"></i> Print</button>
  </div>
</div>
<!-- end: Invoice action-->
@endsection
