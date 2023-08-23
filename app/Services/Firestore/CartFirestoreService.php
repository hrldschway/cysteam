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
                ],
                'orderBy' => [
                    [
                        'field' => ['fieldPath' => 'created_at'],
                        'direction' => 'DESCENDING'
                    ]
                ]
            ]
        ];

        return $this->firebaseService->getCollectionWithStructuredQuery($structuredQuery);
    }

    public function updateCart(string $fullCartPath, $fieldsToUpdate = [])
    {
        $requestData = [
            'headers' => $this->firebaseService->getAuthHeader(),
            'json' => ['fields' => $fieldsToUpdate],
        ];

        if (!empty($updateMask)) {
            $requestData['json']['updateMask'] = ['fieldPaths' => $updateMask];
        }

        $response = $this->firebaseService->client->patch($fullCartPath, $requestData);
        return json_decode($response->getBody(), true);
    }
}
