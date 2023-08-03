<?php

namespace App\Services;

use App\Models\{
    NetworkFlowOperation, 
    NetworkFlowOperationCounter, 
    NetworkFlowOperationCollection, 
    NetworkFlowOperationRemittance,
    NetworkFlowOperationBankDeposit,
    NetworkFlowOperationVerification,
    NetworkFlowOperationWarehouse,
    NetworkFlowOperationDelivery
};

class NetworkFlowOperationService
{
    public function createNetworkFlowOperation(array $data): NetworkFlowOperation
    {
        return NetworkFlowOperation::create($data);
    }

    public function createNetworkFlowOperationCounter(array $data): NetworkFlowOperationCounter
    {
        return NetworkFlowOperationCounter::create($data);
    }

    public function createNetworkFlowOperationCollection(array $data): NetworkFlowOperationCollection
    {
        return NetworkFlowOperationCollection::create($data);
    }

    public function createNetworkFlowOperationRemittance(array $data): NetworkFlowOperationRemittance
    {
        return NetworkFlowOperationRemittance::create($data);
    }

    public function createNetworkFlowOperationBankDeposit(array $data): NetworkFlowOperationBankDeposit
    {
        return NetworkFlowOperationBankDeposit::create($data);
    }

    public function createNetworkFlowOperationVerification(array $data): NetworkFlowOperationVerification
    {
        return NetworkFlowOperationVerification::create($data);
    }

    public function createNetworkFlowOperationWarehouse(array $data): NetworkFlowOperationWarehouse
    {
        return NetworkFlowOperationWarehouse::create($data);
    }

    public function createNetworkFlowOperationDelivery(array $data): NetworkFlowOperationDelivery
    {
        return NetworkFlowOperationDelivery::create($data);
    }
}
