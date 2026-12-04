<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SystemUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $module,
        public string $action,
        public array $data = [],
        public ?int $userId = null
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('system'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'system.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'module' => $this->module,
            'action' => $this->action,
            'data' => $this->data,
            'userId' => $this->userId,
        ];
    }
}