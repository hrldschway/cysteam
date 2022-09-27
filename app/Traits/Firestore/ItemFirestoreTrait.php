<?php

namespace App\Traits\Firestore;

use App\Models\Item;
use Illuminate\Support\Str;
use Kreait\Firebase\Firestore;

trait ItemFirestoreTrait
{
    protected Firestore $firestore;

    public function __construct(Firestore $firestore)
    {
        $this->firestore = $firestore;
    }

    public function updateItemInFirestore(Item $item)
    {
        $variants = $item->itemVariants->map(function ($itemVariant) {
            return [
                'id' => $itemVariant->id,
                'name' => object_get($itemVariant->variant, 'name'),
                'acronym' => object_get($itemVariant->variant, 'acronym'),
                'price' => (float) $itemVariant->price
            ];
        })->toArray();

        $modifiers = $item->modifiers->map(function ($modifier) {
            return [
                'name' => $modifier->name,
                'modifierItems' => $modifier->modifierItems->map(function ($modifierItem) {
                    return [
                        'id' => $modifierItem->id,
                        'item_id' => $modifierItem->item_id,
                        'name' => object_get($modifierItem->item, 'name'),
                        'quantity' => (float) $modifierItem->quantity,
                        'price' => (float) $modifierItem->price
                    ];
                })->toArray()
            ];
        })->toArray();

        $medias = $item->itemMedias->map(function ($media) {
            return [
                'id' => $media->id,
                'image' => [],
                'isCover' => (bool) $media->is_cover,
            ];
        })->toArray();

        $finalItem = [
            "id" => $item->id,
            "query_name" => Str::lower(trim($item->name)),
            "name" => $item->name,
            "item_code" => $item->item_code,
            "price" => (float) $item->price,
            "price_with_tax" => (float) $item->price_with_tax,
            "category_id" => object_get($item->category, 'id'),
            "category_name" => object_get($item->category, 'name'),
            "variants" => $variants,
            "modifiers" => $modifiers,
            "images" => $medias
        ];

        $firestoreDatabase = $this->firestore->database()->collection('sprintydigital/'
            . env('BUSINESS_CODE') . '/items')->document($item->id)->set($finalItem);
    }

    public function deleteItemInFirestore(Item $item)
    {
        $firestoreDatabase = $this->firestore->database()->collection('sprintydigital/'
            . env('BUSINESS_CODE') . '/items')->document($item->id)->delete();
    }

    public function attachItemSizesInFirestore(Item $item)
    {
        $sizes = $item->sizes()->get()->map(function ($size) {
            return [
                'id' => $size->id,
                'name' => $size->name,
                'unit_of_measurement' => $size->unit_of_measurement,
                'quantity' => (float) $size->quantity
            ];
        })->toArray();

        $firestoreDatabase = $this->firestore->database()->collection('sprintydigital/'
            . env('BUSINESS_CODE') . '/items//' . $item->id)->document('sizes')
            ->set($sizes);
    }
}
