<?php

namespace App\Services\Firebase;

use GuzzleHttp\Client;
use Exception;
use Google\Client as Google_Client;

class FirebaseService
{
    private $client;
    private $projectID;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://firestore.googleapis.com/v1/',
            'timeout'  => 20.0,
        ]);
        $this->projectID = 'cysteam-2c20d'; //env('FIREBASE_PROJECT_ID');
    }

    public function getAuthHeader()
    {
		$jsonKeyFilePath = base_path('/firebase_credentials.json');
		$scopes = ['https://www.googleapis.com/auth/datastore', 'https://www.googleapis.com/auth/cloud-platform'];

		$client = new Google_Client();
		$client->setAuthConfig($jsonKeyFilePath);
		$client->setScopes($scopes);

		$accessToken = $client->fetchAccessTokenWithAssertion()["access_token"];

        return [
            'Authorization' => "Bearer {$accessToken}",
            'Content-Type' => 'application/json',
        ];
    }

    public function createDocument($collection, $item)
    {
		try {
			$data = [
						'id' => [
							'integerValue' => $item['id']
						],
						'query_name' => [
							'stringValue' => $item['query_name']
						],
						'name' => [
							'stringValue' => $item['name']
						],
						'description' => [
							'stringValue' => $item['description']
						],
						'item_code' => [
							'stringValue' => $item['item_code']
						],
						'box_code' => [
							'stringValue' => $item['box_code']
						],
						'package_code' => [
							'stringValue' => $item['package_code']
						],
						'unit_of_measurement' => [
							'stringValue' => $item['unit_of_measurement']
						],
						'uom_quantity' => [
							'doubleValue' => $item['uom_quantity']
						],
						'is_display_pos' => [
							'integerValue' => $item['is_display_pos']
						],
						'item_type' => [
							'stringValue' => $item['item_type']
						],
						'width' => [
							'doubleValue' => $item['width']
						],
						'length' => [
							'doubleValue' => $item['length']
						],
						'weight' => [
							'doubleValue' => $item['weight']
						],
						'height' => [
							'doubleValue' => $item['height']
						],
						'price' => [
							'doubleValue' => $item['price']
						],
						'price_with_tax' => [
							'doubleValue' => $item['price_with_tax']
						],
						'updated_at' => [
							'stringValue' => $item['updated_at']
						],
						'category_id' => [
							'integerValue' => $item['category_id']
						],
						'category_name' => [
							'stringValue' => $item['category_name']
						],
						"relationships" => [
							"arrayValue" => [
								"values" => array_map(function ($relationship) {
									return ["stringValue" => $relationship];
								}, $item['relationships'])
							]
						],
						'variants' => [
							'arrayValue' => [
								'values' => []
							]
						],
						'modifiers' => [
							'arrayValue' => [
								'values' => []
							]
						],
						'images' => [
							'arrayValue' => [
								'values' => []
							]
						]
					];
			
			$response = $this->client->post("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}?documentId=" . $item['id'], [
				'headers' => $this->getAuthHeader(),
				'json' => [
					'fields' => $data,
				],
			]);
	
			return json_decode($response->getBody(), true);
		}catch(Exception $e){
			
		}
    }

	public function getDocument($collection, $documentId)
    {
		try{
			$response = $this->client->get("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", [
				'headers' => $this->getAuthHeader(),
			]);

			return json_decode($response->getBody(), true);
		}catch(Exception $e){
			return [];
		}
    }

	public function createDocumentSize($collection, $id, $data)
    {
		try {
			$this->deleteDocument($collection, $id);
			$response = $this->client->post("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}?documentId=" . $id, [
				'headers' => $this->getAuthHeader(),
				'json' => [
					'fields' => $data,
				],
			]);
	
			return json_decode($response->getBody(), true);
		}catch(Exception $e){
			
		}
    }

    public function updateDocument($collection, $documentId, $data, $updateMask = [])
    {
        $requestData = [
            'headers' => $this->getAuthHeader(),
            'json' => [
                'fields' => $data,
            ],
        ];

        if (!empty($updateMask)) {
            $requestData['json']['updateMask'] = [
                'fieldPaths' => $updateMask,
            ];
        }

        $response = $this->client->patch("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", $requestData);

        return json_decode($response->getBody(), true);
    }

    public function deleteDocument($collection, $documentId)
    {
		try {

			$isExist = $this->getDocument($collection, $documentId);

			if ($isExist) {
				$response = $this->client->delete("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", [
					'headers' => $this->getAuthHeader(),
				]);

				return $response->getStatusCode() === 200;
			}

			return true;
		}catch(Exception $e){
			
		}
    }


	public function createFirestoreDocument($collection, $documentId, $data)
    {
		try {
			$response = $this->client->post("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}?documentId=" . $documentId, [
				'headers' => $this->getAuthHeader(),
				'json' => [
					'fields' => $data,
				],
			]);
	
			return json_decode($response->getBody(), true);
		}catch(Exception $e){
			
		}
    }

	public function updateFirestoreDocument($collection, $documentId, $data, $updateMask = [])
    {
        $requestData = [
            'headers' => $this->getAuthHeader(),
            'json' => [
                'fields' => $data,
            ],
        ];

        if (!empty($updateMask)) {
            $requestData['json']['updateMask'] = [
                'fieldPaths' => $updateMask,
            ];
        }

        $response = $this->client->patch("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", $requestData);

        return json_decode($response->getBody(), true);
    }

	public function deleteFirestoreDocument($collection, $documentId)
    {
		try {

			$isExist = $this->getDocument($collection, $documentId);

			if ($isExist) {
				$response = $this->client->delete("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", [
					'headers' => $this->getAuthHeader(),
				]);

				return $response->getStatusCode() === 200;
			}

			return true;
		}catch(Exception $e){
			
		}
    }

	public function getFirestoreDocument($collection, $documentId)
    {
		try {
			$response = $this->client->get("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/".env('BUSINESS_CODE')."/{$collection}/{$documentId}", [
				'headers' => $this->getAuthHeader(),
			]);

			return json_decode($response->getBody(), true);
		}catch(Exception $e){
			return [];
		}
    }
}
