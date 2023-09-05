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

    @livewire('item.inventory-flow-index', ['itemId' => $item->id], key('item-inventory-flow'))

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

    @livewire('inventories.item-inventories', ['itemId' => $item->id])

    @livewire('item.variants', ['itemId' => $item->id])

    @include('item.item-insights', ['itemId' => $item->id])

    @livewire('item.item-counterparts', ['itemId' => $item->id], key(now()))

    @livewire('items.sizes', ['itemId' => $item->id], key(now()))

    @if ($item->item_type != App\Enums\ItemType::GOODS)
        @livewire('items.modifiers', ['itemId' => $item->id], key(now()))
    @endif

    @include('item.related.supplier')

    <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']" :header="[
        'routeText' => 'Attach Manufacturer',
        'routeName' => 'items.attachManufacturerForm',
        'routeParameters' => $item->id,
    ]" :actionLinks="['show', 'destroy']"
        :detachParameters="[$item->id]" />
@endsection
