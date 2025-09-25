<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExportCompleted implements ShouldBroadcastNow
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  /**
   * The user who should receive the notification.
   */
  public int $userId;

  /**
   * The name of the generated file.
   */
  public string $fileName;

  /**
   * Human readable title for the notification.
   */
  public string $title;

  /**
   * Direct download URL for the file.
   */
  public string $downloadUrl;

  /**
   * Optional message.
   */
  public string $message;

  /**
   * Create a new event instance.
   */
  public function __construct(int $userId, string $fileName, string $title, string $downloadUrl, string $message = 'Your export is ready.')
  {
    $this->userId = $userId;
    $this->fileName = $fileName;
    $this->title = $title;
    $this->downloadUrl = $downloadUrl;
    $this->message = $message;
  }

  /**
   * Get the channels the event should broadcast on.
   */
  public function broadcastOn(): Channel
  {
    return new PrivateChannel('exports.' . $this->userId);
  }

  /**
   * Customize the broadcast name (Echo listens for .export.completed).
   */
  public function broadcastAs(): string
  {
    return 'export.completed';
  }

  /**
   * Data to broadcast to the client.
   */
  public function broadcastWith(): array
  {
    return [
      'file_name' => $this->fileName,
      'title' => $this->title,
      'download_url' => $this->downloadUrl,
      'message' => $this->message,
    ];
  }
}
