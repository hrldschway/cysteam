@extends('layouts.admin')

@section('title', 'Purchase Order Report')

@section('breadcrumb-items')
<div class="flex no-printme">
  <li class="breadcrumb-item">
    <a href="{{ route('cart.details', $cart->id) }}" class="text-primary">Cart Details</a>
  </li>
  <li class="breadcrumb-item">
    <a class="text-muted">Refund Items Report</a>
  </li>
</div>
@endsection

@section('content')
<div class="w-100 d-flex justify-content-end">
  <x-font-family/>
</div>
<div class="DefaultClass" id="font">
  <div class="card card-custom">
    <div class="card-body">
      <div class="d-flex flex-col align-items-center justify-content-start">
        <div class="w-100 d-flex justify-content-center">
          <img src="{{ config('company.logo') }}" alt="" style="height: 100px; width: 180px">
        </div>
        <h1 class="text-dark mt-5 font-weight-bolder">REFUND RECEIPT</h1>
        <div class="w-100 d-flex flex-col">
            <div class="d-flex justify-content-start align-items-end mb-2" style="width: 400px">
                <span class="text-lg text-dark font-weight-bold mr-2">Date:</span>
                <span class="text-md text-dark border-b border-dark w-100">{{ date('F j, Y', strtotime($refundDate)) }}</span>
            </div>
            <div class="d-flex justify-content-start align-items-end mb-2" style="width: 400px">
                <span class="text-lg text-dark font-weight-bold mr-2 whitespace-no-wrap">Receipt Number:</span>
                <span class="text-md text-dark border-b border-dark w-100">{{ $cart->reference_number }}</span>
            </div>
        </div>
        <div class="w-100 d-flex flex-col mt-5">
            <span class="text-xl font-weight-bolder text-dark">Customer Information</span>
            <div class="d-flex justify-content-start align-items-end mb-2" style="width: 500px">
                <span class="text-lg text-dark font-weight-bold mr-2">Name:</span>
                <span class="text-md text-dark border-b border-dark w-100">{{ $cart->customer->name }}</span>
            </div>
            <div class="d-flex justify-content-start align-items-end mb-2" style="width: 500px">
                <span class="text-lg text-dark font-weight-bold mr-2">Address:</span>
                <span class="text-md text-dark border-b border-dark w-100">
                    {{ ($cart->customer->street && $cart->customer->barangay->name && $cart->customer->municipality->name) ? ($cart->customer->street . ',' . ' ' . $cart->customer->barangay->name . ',' . ' ' . $cart->customer->municipality->name) : null }}</span>
            </div>
            <div class="d-flex justify-content-start align-items-end mb-2" style="width: 500px">
                <span class="text-lg text-dark font-weight-bold mr-2">Phone:</span>
                <span class="text-md text-dark border-b border-dark w-100">{{ $cart->customer->contact_number ?? null }}</span>
            </div>
        </div>
        <div class="border-2 border-dark mt-5 w-100" style="min-height: 700px">
          <table class="w-100">
            <thead>
              <th class="border-end border-b-2 border-dark text-left">Item Description</th>
              <th class="border-end border-b-2 border-dark text-left">Quantity</th>
              <th class="border-end border-b-2 border-dark text-left">Price</th>
              <th class="border-end border-b-2 border-dark text-right">Subtotal</th>
            </thead>
            <tbody>
              @foreach ($cartItems as $cartItem)
              <tr class="text-lg">
                <td class="text-left">{{ $cartItem->item->name }}</td>
                <td class="text-left">{{ $cartItem->item->quantity }}</td>
                <td class="text-left">{{ $cartItem->item->price }}</td>
                <td class="text-right">{{ $cartItem->total_amount }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="w-100 d-flex justify-content-end mt-5">
            <div class="d-flex flex-col">
                <span class="text-lg text-dark text-right font-weight-bold mr-2">
                    Total item(s) refunded:
                </span>
                <span class="text-lg text-dark text-right font-weight-bold mr-2">
                    Total:
                </span>
            </div>
            <div class="d-flex flex-col" style="width: 200px">
                <span class="text-lg text-dark text-right font-weight-bold border-b border-dark">
                    {{ $cartItems->count() }}
                </span>
                <span class="text-lg text-dark text-right font-weight-bold border-b border-dark">
                    {{ number_format($cartItems->sum('total_amount'), 2) }}
                </span>
            </div>
        </div>
        <div class="w-100 d-flex justify-content-between mt-5 border-2 border-dark px-2 py-5">
          <div class="d-flex flex-col align-items-center" style="width: 200px">
            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">{{ $preparedBy->name }}</span>
            <span class="text-dark text-lg font-weight-bold">{{ $preparedBy->type }}</span>
          </div>
          <div class="d-flex flex-col align-items-center" style="width: 200px">
            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">{{ $checkedBy->name }}</span>
            <span class="text-dark text-lg font-weight-bold">{{ $checkedBy->type }}</span>
          </div>
          <div class="d-flex flex-col align-items-center" style="width: 200px">
            <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">{{ $approvedBy->name }}</span>
            <span class="text-dark text-lg font-weight-bold">{{ $approvedBy->type }}</span>
          </div>
        </div>
        <div class="w-100 d-flex mt-5">
          <span class="text-md text-dark font-weight-bold mr-2">Print Date & Time: </span>
          <span class="text-md" style="color: #aaa">{{ $currentDateAndTime }}</span>
        </div>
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

