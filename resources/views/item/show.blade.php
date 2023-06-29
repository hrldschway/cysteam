@extends('layouts.admin')

@section('title', 'Show Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Item Details</span>
    </li>
@endsection

@section('content')
    @livewire('item.item-details', ['itemId' => $item->id])
    <div class="col-12">
        <div class="row">
            <div class="col-md-4">
                @livewire('histories.item-price', ['itemId' => $item->id])
            </div>
            <div class="col-md-4">
                @livewire('histories.item-purchase-price', ['itemId' => $item->id])
            </div>
            <div class="col-md-4">
                @livewire('histories.item-supplier-price', ['itemId' => $item->id])
            </div>
        </div>
    </div>

    <div class="col-12">
        @livewire('inventories.item-inventories', ['itemId' => $item->id])
    </div>

    <div class="col-12">
        @livewire('item.variants', ['itemId' => $item->id])
    </div>

    <div class="col-12">
        @include('item.item-insights', ['itemId' => $item->id])
    </div>

    <div class="col-12">
        @livewire('item.item-counterparts', ['itemId' => $item->id], key(now()))
    </div>

    <div class="col-12">
        @livewire('items.sizes', ['itemId' => $item->id], key(now()))
    </div>

    @if ($item->item_type != App\Enums\ItemType::GOODS)
        <div class="col-12">
            @livewire('items.modifiers', ['itemId' => $item->id], key(now()))
        </div>
    @endif

    <div class="col-sm-12 table-responsive">
        @include('item.related.supplier')
    </div>

    <div class="col-sm-12 table-responsive">
        <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']"
            :header="['routeText' => 'Attach Manufacturer', 'routeName' => 'items.attachManufacturerForm', 'routeParameters' => $item->id]"
            :actionLinks="['show', 'destroy']" :detachParameters="[$item->id]" />
    </div>
@endsection
