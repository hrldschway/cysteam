<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExportFailed implements ShouldBroadcastNow
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  public int $userId;
  public string $title;
  public string $message;
  public ?string $error;

  public function __construct(int $userId, string $title = 'Items Export Failed', string $message = 'The export failed to complete.', ?string $error = null)
  {
    $this->userId = $userId;
    $this->title = $title;
    $this->message = $message;
    $this->error = $error;
  }

  public function broadcastOn(): Channel
  {
    return new PrivateChannel('exports.' . $this->userId);
  }

  public function broadcastAs(): string
  {
    return 'export.failed';
  }

  public function broadcastWith(): array
  {
    return [
      'title' => $this->title,
      'message' => $this->message,
      'error' => $this->error,
    ];
  }
}
