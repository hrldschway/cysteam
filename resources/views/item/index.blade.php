@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
<li class="breadcrumb-item">
  <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="row mb-5">
    <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $itemGoods }}</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Goods</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-supermarket text-success icon-3x"></i>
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
                    <div class="font-size-h3 font-weight-bolder">{{ $itemServices }}</div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Services</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon-tea-cup text-warning icon-3x"></i>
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
                    <div class="font-size-h3 font-weight-bolder">{{ $itemRentals }}</div>
                    <div class="text-black-50 font-size-h6 font-weight-bold">Rental</div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="flaticon2-writing text-primary icon-3x"></i>
                </div>
          </div>
      </div>
    </div>
  </div>
</div>
@livewire('item.index')

@endsection
