<?php

namespace App\Traits\Firestore;

use App\Models\Item;
use App\Models\Size;
use Illuminate\Support\Str;

trait ItemFirestoreTrait
{
    public function __construct()
    {
    }

    public function checkIfItemExistsInFirestore(Item $item): bool
    {
        // return $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->snapshot()->exists();
		return false;
    }

    public function checkIfSizeExistsInFirestore(Item $item, int $sizeId): bool
    {
        // return $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->collection('sizes')->document($sizeId)
        //     ->snapshot()->exists();
		return false;
    }

    public function updateItemInFirestore(Item $item)
    {
        // $variants = $item->itemVariants->map(function ($itemVariant) {
        //     return [
        //         'id' => $itemVariant->id,
        //         'name' => object_get($itemVariant->variant, 'name'),
        //         'acronym' => object_get($itemVariant->variant, 'acronym'),
        //         'price' => (float) $itemVariant->price
        //     ];
        // })->toArray();

        // $modifiers = $item->modifiers->map(function ($modifier) {
        //     return [
        //         'name' => $modifier->name,
        //         'modifierItems' => $modifier->modifierItems->map(function ($modifierItem) {
        //             return [
        //                 'id' => $modifierItem->id,
        //                 'item_id' => $modifierItem->item_id,
        //                 'name' => object_get($modifierItem->item, 'name'),
        //                 'quantity' => (float) $modifierItem->quantity,
        //                 'price' => (float) $modifierItem->price
        //             ];
        //         })->toArray()
        //     ];
        // })->toArray();

        // $medias = $item->itemMedias->map(function ($media) {
        //     return [
        //         'id' => $media->id,
        //         'image' => [],
        //         'isCover' => (bool) $media->is_cover,
        //     ];
        // })->toArray();

        // $finalItem = [
        //     "id" => $item->id,
        //     "query_name" => Str::lower(trim($item->name)),
        //     "name" => $item->name,
        //     "item_code" => $item->item_code,
        //     "price" => (float) $item->price,
        //     "price_with_tax" => (float) $item->price_with_tax,
        //     "category_id" => object_get($item->category, 'id'),
        //     "category_name" => object_get($item->category, 'name'),
        //     "variants" => $variants,
        //     "modifiers" => $modifiers,
        //     "images" => $medias
        // ];

        // $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->set($finalItem);
    }

    public function deleteItemInFirestore(Item $item)
    {
        // $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->delete();
    }

    public function attachItemSizesInFirestore(Item $item, array $sizeIds)
    {
        // foreach ($sizeIds as $sizeId) {
        //     if ($size = Size::find($sizeId)) {
        //         $this->attachSizeInFirestore($item, $size);
        //     }
        // }

        // $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->update([
        //         ['path' => 'relationships', 'value' => FieldValue::arrayUnion(['sizes'])]
        //     ]);
    }

    public function detachItemSizesInFirestore(Item $item, array $sizeIds)
    {
        // foreach ($sizeIds as $sizeId) {
        //     if ($size = Size::find($sizeId)) {
        //         $this->detachSizeInFirestore($item, $size);
        //     }
        // }

        // if ($item->sizes()->doesntExist()) {
        //     $this->firestore->database()->collection('sprintydigital')
        //         ->document(env('BUSINESS_CODE'))->collection('items')
        //         ->document($item->id)->update([
        //             ['path' => 'relationships', 'value' => FieldValue::arrayRemove(['sizes'])]
        //         ]);
        // }
    }

    public function attachSizeInFirestore(Item $item, Size $size)
    {
        // $this->firestore->database()->collection('sprintydigital')
        //     ->document(env('BUSINESS_CODE'))->collection('items')
        //     ->document($item->id)->collection('sizes')
        //     ->document($size->id)->set(
        //         $sizeFirestoreData = [
        //             'id' => $size->id,
        //             'name' => $size->name,
        //             'unit_of_measurement' => $size->unit_of_measurement,
        //             'quantity' => (float) $size->quantity
        //         ]
        //     );
    }

    public function detachSizeInFirestore(Item $item, Size $size)
    {
        // if ($isSizeExistsInFirestore = $this->checkIfSizeExistsInFirestore($item, $size->id)) {
        //     $this->firestore->database()->collection('sprintydigital')
        //         ->document(env('BUSINESS_CODE'))->collection('items')
        //         ->document($item->id)->collection('sizes')
        //         ->document($size->id)->delete();
        // }
    }
}
