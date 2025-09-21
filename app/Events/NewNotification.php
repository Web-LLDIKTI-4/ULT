<?php
// app/Events/NewNotification.php
namespace App\Events;

use App\Models\Notifications;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;

    public function __construct($userId, $title, $message)
    {
        // Save ke database
        $this->notification = Notifications::create([
            'userid' => $userId,
            'title' => $title,
            'message' => $message,
        ]);
    }

    public function broadcastOn()
    {
        return new Channel("user.{$this->notification->userid}");
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->notification->id,
            'title' => $this->notification->title,
            'message' => $this->notification->message,
            'is_read' => $this->notification->is_read,
            'created_at' => $this->notification->created_at,
        ];
    }

    // Optional: Custom event name
    public function broadcastAs()
    {
        return 'notification.new';
    }
}