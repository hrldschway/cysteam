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

    @livewire('item.variants.index', ['itemId' => $item->id])

    @include('item.item-insights', ['itemId' => $item->id])

    @livewire('item.sizes.index', ['itemId' => $item->id], key(now()))

    @livewire('item.counterparts.index', ['itemId' => $item->id], key(now()))

    @if ($item->item_type != App\Enums\ItemType::GOODS)
        @livewire('items.modifiers', ['itemId' => $item->id], key(now()))
    @endif

    @livewire('item.suppliers.index', ['itemId' => $item->id], key(now()))

    <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']" :header="[
        'routeText' => 'Attach Manufacturer',
        'routeName' => 'items.attachManufacturerForm',
        'routeParameters' => $item->id,
    ]" :actionLinks="['show', 'destroy']"
        :detachParameters="[$item->id]" />
@endsection
