<?php

namespace App\Services\Firebase;

use GuzzleHttp\Client;
use Google\Client as GoogleClient;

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
		$this->projectID = env('FIREBASE_PROJECT_ID', 'cysteam-2c20d');
	}

	public function getAuthHeader()
	{
		$jsonKeyFilePath = base_path('/firebase_credentials.json');
		$scopes = ['https://www.googleapis.com/auth/datastore', 'https://www.googleapis.com/auth/cloud-platform'];

		$client = new GoogleClient();
		$client->setAuthConfig($jsonKeyFilePath);
		$client->setScopes($scopes);

		$accessToken = $client->fetchAccessTokenWithAssertion()["access_token"];

		return [
			'Authorization' => "Bearer {$accessToken}",
			'Content-Type' => 'application/json',
		];
	}

	public function getCollection(string $collectionPath)
	{
		$fullPath = "projects/{$this->projectID}/databases/(default)/documents/sprintydigital/"
			. env('BUSINESS_CODE') . "/{$collectionPath}";

		$response = $this->client->get($fullPath, [
			'headers' => $this->getAuthHeader()
		]);

		return json_decode($response->getBody(), true);
	}

	public function getCollectionWithStructuredQuery(array $structuredQuery = [])
	{
		$projectPath = "projects/{$this->projectID}/databases/(default)/documents"
			. "/sprintydigital/" . env('BUSINESS_CODE') . ":runQuery";

		$response = $this->client->post($projectPath, [
			'headers' => $this->getAuthHeader(),
			'json' => $structuredQuery
		]);

		return json_decode($response->getBody(), true);
	}

	public function getDocument(string $collectionPath, string $documentId)
	{
		$response = $this->client->get("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/"
			. env('BUSINESS_CODE') . "/{$collectionPath}/{$documentId}", [
			'headers' => $this->getAuthHeader(),
		]);

		return json_decode($response->getBody(), true);
	}

	public function patchDocument(string $collectionPath, string $documentId, array $data, array $updateMask = [])
	{
		$requestData = [
			'headers' => $this->getAuthHeader(),
			'json' => ['fields' => $data],
		];

		if (!empty($updateMask)) {
			$requestData['json']['updateMask'] = ['fieldPaths' => $updateMask];
		}

		$response = $this->client->patch("projects/{$this->projectID}/databases/(default)/documents/sprintydigital/"
			. env('BUSINESS_CODE') . "/{$collectionPath}/{$documentId}", $requestData);

		return json_decode($response->getBody(), true);
	}

	public function deleteDocument(string $collectionPath, string $documentId)
	{
		$response = $this->client->delete(
			"projects/{$this->projectID}/databases/(default)/documents/sprintydigital/"
				. env('BUSINESS_CODE') . "/{$collectionPath}/{$documentId}",
			[
				'headers' => $this->getAuthHeader(),
			]
		);

		return $response->getStatusCode() === 200;
	}
}
