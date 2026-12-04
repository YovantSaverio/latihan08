<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class DataChanged implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public string $action) {}

    public function broadcastOn(): array
    {
        return [new Channel('biodata')];
    }

    public function broadcastAs(): string
    {
        return 'data.changed';
    }

    public function broadcastWith(): array
    {
        return ['action' => $this->action];
    }
}