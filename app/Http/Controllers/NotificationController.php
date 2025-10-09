<?php
// app/Http/Controllers/NotificationController.php
namespace App\Http\Controllers;

use App\Events\NewNotification; // Import event baru
use App\Models\Notifications;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notifications::where('userid', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($notifications);
    }

    public function markAsRead($id)
    {
        $notification = Notifications::where('userid', auth()->id())
            ->findOrFail($id);
        
        $notification->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notifications::where('userid', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function create()
    {
        // Gunakan event baru
        NewNotification::dispatch(
            auth()->id(),
            '/route/route', // Example route
            'Test Notification',
            'This is a test notification sent at ' . now()->format('H:i:s')
        );
        
        return response()->json([
            'message' => 'Test notification sent',
            'user_id' => auth()->id(),
            'channel' => 'user.' . auth()->id()
        ]);
    }

    public function deleteAllRead()
    {
        Notifications::where('userid', auth()->id())
            ->where('is_read', true)
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Check for new notifications since last check (for polling)
     */
    public function checkNew(Request $request)
    {
        $timestamp = $request->get('timestamp');
        
        if (!$timestamp) {
            return response()->json(['data' => []]);
        }

        // Convert timestamp ke Carbon date
        $lastCheck = \Carbon\Carbon::createFromTimestamp($timestamp / 1000);
        
        // Get notifications yang lebih baru dari timestamp
        $newNotifications = Notifications::where('userid', auth()->id())
            ->where('created_at', '>', $lastCheck)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'route' => $notification->route,
                    'is_read' => $notification->is_read,
                    'created_at' => $notification->created_at->toISOString(),
                ];
            });

        return response()->json([
            'data' => $newNotifications,
            'count' => $newNotifications->count(),
            'timestamp' => now()->timestamp * 1000
        ]);
    }
}
