<?php

namespace App\Events\Items;

use App\Enums\ItemHistoryType;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ItemHistoryWasGenerated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $itemHistoryType;
    public $modelId;
    public $previousPrice;
    public $updatedPrice;
    public $userId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(ItemHistoryType $itemHistoryType, $modelId, $previousPrice, $updatedPrice, $userId)
    {
        $this->itemHistoryType = $itemHistoryType;
        $this->modelId = $modelId;
        $this->previousPrice = $previousPrice;
        $this->updatedPrice = $updatedPrice;
        $this->userId = $userId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
