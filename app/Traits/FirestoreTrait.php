<?php

namespace App\Traits;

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

        $category_id = '';
        $category_name = '';
        $variants = [];
        $modefiers = [];

        if ($item->category) {
            $category_id = $item->category->id;
            $category_name = $item->category->name;
        }

        $queryName = strtolower(trim($item->name));

        foreach ($item->itemVariants as $itemVariant) {
            array_push($variants, [
                "id" => $itemVariant->id,
                "name" => $itemVariant->variant->name,
                "acronym" => $itemVariant->variant->acronym,
                "price" => $itemVariant->price
            ]);
        }
        
        foreach ($item->modifiers as $modifier) {
            $modifierItems = [];
            foreach ($modifier->modifierItems as $modifierItem) {
                array_push($modifierItems, [
                    "id" => $modifierItem->id,
                    "item_id" => $modifierItem->item->id,
                    "name" => $modifierItem->item->name,
                    "quantity" => $modifierItem->quantity,
                    "price" => $modifierItem->price,
                ]);
            }

            $modefier = [
                "name" => $modifier,
                "items" => $modifierItems
            ];

            array_push($modefiers, $modefier);
        }

        $myItem = [
            "id" => $item->id,
            "query_name" => $queryName,
            "name" => $item->name,
            "item_code" => $item->item_code,
            "price" => $item->price,
            "price_with_tax" => $item->price_with_tax,
            "category_id"=> $category_id,
            "category_name"=> $category_name,
            "variants" => $variants,
			"modefiers" => $modefiers,
        ];

        // $queryName = strtolower(trim($item->name));

        // $variants = [];
        // foreach ($item->itemVariants as $itemVariant) {
        //     array_push($variants, [
        //         "id" => $itemVariant->id,
        //         "name" => $itemVariant->variant->name,
        //         "price" => $itemVariant->price
        //     ]);
        // }
        
        // $myItem = [
        //     "id" => $item->id,
        //     "query_name" => $queryName,
        //     "name" => $item->name,
        //     "item_code" => $item->item_code,
        //     "price" => $item->price,
        //     "price_with_tax" => $item->price_with_tax,
        //     "category_id" => $item->category ? $item->category->id : '',
        //     "category_name" => $item->category ? $item->category->name : '',
        //     "item_code" => $item->item_code,
        //     "variants" => $variants
        // ];

        $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/items')->document($item->id)->set($myItem);
    }

    public function updateAppDiscountInFirestore($appDiscount)
    {
        $firestoreDatabase = $this->firestore->database();
        $queryName = strtolower(trim($appDiscount->name));
        $myAppDiscount = [
            "id" => $appDiscount->id,
            "query_name" => $queryName,
            "name" => $appDiscount->name,
            "discount" => $appDiscount->discount,
            "is_percentage" => $appDiscount->is_percentage,
            "type" => $appDiscount->type,
        ];
        
        $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/discounts')->document($appDiscount->id)->set($myAppDiscount);
    }

    public function updateCustomerInFirestore($customer)
    {
        $firestoreDatabase = $this->firestore->database();
        $queryName = strtolower(trim($customer->name));
        $myCustomer = [
            "id" => $customer->id,
            "query_name" => $queryName,
            "name" => $customer->personnel_name,
            "contact_number" => $customer->contact_number,
            "email" => $customer->email,
            "credit_limit" => $customer->credit_limit,
        ];

        $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/customers')->document($customer->id)->set($myCustomer);
    }
}
