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
     * Notifikasi yang lebih baru dari after_id (untuk polling).
     * Memakai ID agar tidak bergantung pada jam komputer pengguna.
     */
    public function checkNew(Request $request)
    {
        $notifications = Notifications::where('userid', auth()->id());
        $lastId = (int) (clone $notifications)->max('id');

        return response()->json([
            'data' => (clone $notifications)
                ->where('id', '>', $request->integer('after_id', $lastId))
                ->latest('id')
                ->limit(10)
                ->get(),
            'last_id' => $lastId,
            'unread_count' => (clone $notifications)->where('is_read', false)->count(),
        ]);
    }
}
