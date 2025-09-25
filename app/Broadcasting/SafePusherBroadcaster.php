<?php

namespace App\Broadcasting;

use Illuminate\Broadcasting\Broadcasters\PusherBroadcaster;
use Illuminate\Support\Facades\Log;

class SafePusherBroadcaster extends PusherBroadcaster
{
    /**
     * Override broadcast to guard against missing channels property causing notices.
     */
    public function broadcast(array $channels, $event, array $payload = [])
    {
        try {
            parent::broadcast($channels, $event, $payload);
        } catch (\ErrorException $e) {
            // Specifically ignore undefined property stdClass::$channels then continue silently.
            if (str_contains($e->getMessage(), 'Undefined property: stdClass::$channels')) {
                Log::warning('SafePusherBroadcaster suppressed channels property notice', [
                    'channels' => $channels,
                    'event' => $event,
                ]);
                return;
            }
            throw $e; // rethrow anything else
        }
    }
}
