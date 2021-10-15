@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
<li class="breadcrumb-item">
  <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h5 font-weight-bolder">{{ $itemGoods }}</div>
                        <div class="text-black-50 font-size-h5 font-weight-bold">Goods</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-boxes text-success icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h5 font-weight-bolder">{{ $itemServices }}</div>
                    <div class="text-black-50 font-size-h5 font-weight-bold">Services</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fa fa-tools text-info icon-2x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
          <div class="d-flex justify-content-between">
                <div>
                    <div class="font-size-h5 font-weight-bolder">{{ $itemRentals }}</div>
                    <div class="text-black-50 font-size-h5 font-weight-bold">Rental</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fa fa-file-signature text-primary icon-2x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>
</div>
@livewire('item.index')

@endsection
