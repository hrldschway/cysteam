<?php

namespace App\Traits;

use App\Models\Item;
use Kreait\Firebase\Firestore;

trait FirestoreTrait
{
    protected $firestore;

    public function __construct(Firestore $firestore)
    {
        $this->firestore = $firestore;
    }

    public function updateItemInFirestore($item)
    {
		$firestoreDatabase = $this->firestore->database();

		$myItem = [
			"id" => $item->id,
			"display_name" => $item->name,
			"name" => strtolower($item->name),
			"item_code" => $item->item_code,
			"price" => $item->price,
			"price_with_tax" => $item->price_with_tax,
			"category_id" => $item->category->id,
			"category_name" => $item->category->name,
			"item_code" => $item->item_code,
			"updated_at" => date($item->updated_at)
		];

		$firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/items')->document($item->id)->set($myItem);
    }
}