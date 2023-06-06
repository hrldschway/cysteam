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

	public function createItemInFirestore(Item $item, $path=null)
    {
		// Todo: to remove after few weeks of production use
		if (!$path) {
			return;
		}

		$relationships = [];
		if ($item->sizes) {
			$relationships[] = 'Sizes';
		}
		if ($item->itemVariants) {
			$relationships[] = 'Variants';
		}
		if ($item->modifierItems) {
			$relationships[] = 'Modifiers';
		}

		$values = [];
		foreach ($relationships as $relationship) {
			$values[] = ['stringValue' => $relationship];
		}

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
			"relationships" => [
				'arrayValue' => [
					'values' => $values
				]
			],
			"updated_at" => (string) $item->updated_at
        ];

		$this->firebaseService->deleteDocument($path, $item->id);
		$this->firebaseService->createDocument($path, $finalItem);

		foreach ($item->sizes as $itemSize) {
			$sizeData = [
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
					'doubleValue' => (float) $itemSize->quantity
				]
			];
	
			$this->firebaseService->createDocumentSize("$path/{$item->id}/sizes", $itemSize->id, $sizeData);
		}
    }

	public function updateItemInFirestore(Item $item, $path=null)
	{
		// Todo: to remove after few weeks of production use
		if (!$path) {
			return;
		}

		$relationships = [];
		if ($item->sizes) {
			$relationships[] = 'Sizes';
		}
		if ($item->itemVariants) {
			$relationships[] = 'Variants';
		}
		if ($item->modifierItems) {
			$relationships[] = 'Modifiers';
		}

		$values = [];
		foreach ($relationships as $relationship) {
			$values[] = ['stringValue' => $relationship];
		}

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
			"relationships" => [
				'arrayValue' => [
					'values' => $values
				]
			],
			'updated_at' => [
				'stringValue' => (string) $item->updated_at
			]
		];
	
		$this->firebaseService->updateDocument($path, $item->id, $data);
	
		foreach ($item->sizes as $itemSize) {
			$sizeData = [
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
					'doubleValue' => (float) $itemSize->quantity
				]
			];
	
			$this->firebaseService->createDocumentSize("$path/{$item->id}/sizes", $itemSize->id, $sizeData);
		}
	}
	

    public function deleteItemInFirestore($itemId, $path = null)
    {
		// Todo: to remove after few weeks of production use
		if (!$path) {
			return;
		}

        $this->firebaseService->deleteDocument($path, $itemId);
    }
}
