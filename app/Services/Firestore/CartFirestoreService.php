<?php

namespace App\Services\Firestore;

use App\Services\Firebase\FirebaseService;

class CartFirestoreService
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function getCarts()
    {
        $structuredQuery = [
            'structuredQuery' => [
                'from' => [
                    [
                        'collectionId' => 'carts',
                        'allDescendants' => false
                    ]
                ],
                'where' => [
                    'fieldFilter' => [
                        'field' => ['fieldPath' => 'state'],
                        'op' => 'EQUAL',
                        'value' => ['stringValue' => 'firestore']
                    ]
                ]
            ]
        ];

        return $this->firebaseService->getCollectionWithStructuredQuery($structuredQuery);
    }
}
