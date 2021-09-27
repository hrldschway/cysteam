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
        $queryName = strtolower(trim($item->name));
        $myItem = [
            "id" => $item->id,
            "query_name" => $queryName,
            "name" => $item->name,
            "item_code" => $item->item_code,
            "price" => $item->price,
            "price_with_tax" => $item->price_with_tax,
            "category_id" => $item->category ? $item->category->id : '',
            "category_name" => $item->category ? $item->category->name : '',
            "item_code" => $item->item_code
        ];

        $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/items')->document($item->id)->set($myItem);
    }
}
