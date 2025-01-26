<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class RideRequestSent implements ShouldBroadcast {
    public $rideRequest;

    public function __construct($rideRequest) {
        $this->rideRequest = $rideRequest;
    }

    public function broadcastOn() {
        return new Channel('ride-requests');
    }
}

