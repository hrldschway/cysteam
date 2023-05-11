<?php

namespace App\Traits\Firestore;

use App\Models\Item;
use App\Models\Size;
use Illuminate\Support\Str;
use App\Services\Firebase\FirebaseService;

trait ItemFirestoreTrait
{
	private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
		$this->firebaseService = $firebaseService;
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

	public function createItemInFirestore(Item $item)
    {
        $finalItem = [
            "id" => $item->id,
            "query_name" => Str::lower(trim($item->name)),
            "name" => $item->name,
			"description" => $item->description ?? '',
            "item_code" => $item->item_code ?? '',
			"box_code" => $item->box_code ?? '',
			"package_code" => $item->package_code ?? '',
			"width" => $item->width ?? 0,
			"height" => $item->height ?? 0,
			"length" => $item->length ?? 0,
			"weight" => $item->weight ?? 0,
			"unit_of_measurement" => $item->unit_of_measurement ?? '',
			"uom_quantity" => $item->uom_quantity ?? 0,
			"item_type" => $item->item_code ?? '',
            "price" => (float) $item->price ?? 0,
            "price_with_tax" => (float) $item->price_with_tax ?? 0,
            "category_id" => $item->category->id ?? 0,
            "category_name" => $item->category->name ?? '',
			"is_display_pos" => $item->is_display_pos ?? 0,
			"updated_at" => (string) $item->updated_at
        ];

		$this->firebaseService->createDocument('items', $finalItem);
    }

    public function updateItemInFirestore(Item $item)
    {
        // $variants = $item->itemVariants->map(function ($itemVariant) {
        //     return [
        //         'id' => [
		// 			'integerValue' => $itemVariant->id
		// 		],
        //         'name' => [
		// 			'stringValue' => $itemVariant->name
		// 		],
        //         'acronym' => [
		// 			'stringValue' => $itemVariant->acronym
		// 		],
        //         'price' => [
		// 			'integerValue' => $itemVariant->price
		// 		]
        //     ];
        // })->toArray();

		$itemSizes = $item->sizes->map(function ($itemSize) {
            return [
                'id' => [
					'integerValue' => $itemSize->id
				],
                'name' => [
					'stringValue' => $itemSize->name
				],
				'unit_of_measurement' => [
					'stringValue' => $itemSize->unit_of_measurement
				],
                'quantity' => [
					'numberValue' => (float) $itemSize->quantity
				]
            ];
        })->toArray();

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

		$data = [
			'id' => [
				'integerValue' => $item->id
			],
			'query_name' => [
				'stringValue' => Str::lower(trim($item->name))
			],
			'name' => [
				'stringValue' => $item->name
			],
			'description' => [
				'stringValue' => $item->description ?? ''
			],
			'item_code' => [
				'stringValue' => $item->item_code ?? ''
			],
			'box_code' => [
				'stringValue' => $item->box_code ?? ''
			],
			'package_code' => [
				'stringValue' => $item->package_code ?? ''
			],
			'unit_of_measurement' => [
				'stringValue' => $item->unit_of_measurement ?? ''
			],
			'uom_quantity' => [
				'doubleValue' => $item->uom_quantity ?? 0
			],
			'item_type' => [
				'stringValue' => $item->item_code ?? ''
			],
			'width' => [
				'doubleValue' => $item->width ?? 0
			],
			'length' => [
				'doubleValue' => $item->length ?? 0
			],
			'weight' => [
				'doubleValue' => $item->weight ?? 0
			],
			'height' => [
				'doubleValue' => $item->height ?? 0
			],
			'price' => [
				'doubleValue' => (float) $item->price ?? 0
			],
			'price_with_tax' => [
				'doubleValue' => (float) $item->price_with_tax ?? 0
			],
			'category_id' => [
				'integerValue' => $item->category->id ?? 0
			],
			'category_name' => [
				'stringValue' => $item->category->name ?? ''
			],
			'is_display_pos' => [
				'integerValue' => $item->is_display_pos ?? 0
			],
			'updated_at' => [
				'stringValue' => (string) $item->updated_at
			],
			'sizes' => $itemSizes
			// 'variants' => $variants,
			// 'modifiers' => [
			// 	'arrayValue' => [
			// 		'values' => []
			// 	]
			// ],
			// 'images' => [
			// 	'arrayValue' => [
			// 		'values' => []
			// 	]
			// ]
		];

		$this->firebaseService->updateDocument('items', $item->id, $data);
    }

    public function deleteItemInFirestore($itemId)
    {
        $this->firebaseService->deleteDocument('items', $itemId);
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
