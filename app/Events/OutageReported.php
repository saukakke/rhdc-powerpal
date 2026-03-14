<?php

namespace App\Events;
use App\Models\Outage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OutageReported
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $outage;

    public function __construct(Outage $outage)
    {
        $this->outage = $outage;
    }

    public function broadcastOn(): array
    {
        return [new Channel('outages')];
    }
}