<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User; // Asumsi model User Anda ada di sini

class ProfileController extends Controller
{
    // Opsi limit untuk tugas di dashboard/deadline (opsional, jika Anda ingin menyimpannya di settings)
    const ALLOWED_LIMITS = [5, 10, 25, 50]; 

    // --- 1. HALAMAN UTAMA PROFILE ---
    public function index()
    {
        $user = auth()->user();
        
        $settings = $user->settings ?? []; 
        
        $totalTugas   = $user->tugas->count();
        $tugasSelesai = $user->tugas->where('is_completed', true)->count();
        $tugasTersisa = $totalTugas - $tugasSelesai;
        
        return view('profile.index', compact(
            'user',
            'settings',
            'totalTugas',
            'tugasSelesai',
            'tugasTersisa'
        ));
    }


    // --- 2. UPDATE DATA PROFILE (Username, Email, Password baru opsional) ---
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => ['required','string','max:255', Rule::unique('users','username')->ignore($user->id)],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique'    => 'Email sudah digunakan.',
        ]);

        $user->username = $request->username;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile berhasil diperbarui!');
    }

    // --- 3. MENAMPILKAN SETTINGS NOTIFIKASI & SCHEDULE ---
    public function showSettings()
    {
        // Ambil settings dari user. Jika kolom settings di tabel users adalah JSON:
        $user = auth()->user();
        $settings = json_decode($user->settings ?? '{}', true); // Decode JSON atau array kosong

        return view('profile.settings', compact('settings'));
    }

    // --- 4. MENYIMPAN SETTINGS NOTIFIKASI & SCHEDULE ---
    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        
        // Validation (contoh untuk toggle)
        $request->validate([
            'study_day_monday' => 'nullable|boolean',
            'deadline_reminder' => 'nullable|boolean',
            // ... validasi toggle lainnya ...
        ]);
        
        // Ambil semua data yang di-post kecuali _token
        $newSettings = $request->except('_token');

        // Simpan sebagai JSON ke kolom 'settings' di tabel users
        $user->settings = json_encode($newSettings);
        $user->save();

        return redirect()->route('profile.settings')->with('success', 'Pengaturan berhasil disimpan!');
    }

    // --- 5. MENAMPILKAN RIWAYAT NOTIFIKASI ---
    public function showNotificationHistory(Request $request)
    {
        $user = auth()->user();
        $filterType = $request->query('type', null); // 'task', 'reminder', 'deadline_alert', 'setting', or null for all

        $query = $user->notifications()->orderBy('created_at', 'desc');

        // Apply type filter if provided
        if ($filterType && in_array($filterType, ['task', 'reminder', 'deadline_alert', 'setting'])) {
            $query->where('type', $filterType);
        }

        $notifications = $query->paginate(15);
        $currentFilter = $filterType;

        return view('profile.notification_history', compact('notifications', 'currentFilter'));
    }

    // Mark a single notification as read
    public function markNotificationAsRead($notificationId)
    {
        $notification = \App\Models\Notification::findOrFail($notificationId);
        
        // Verify user owns this notification
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->markAsRead();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'id' => $notification->id]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    // Mark all notifications as read
    public function markAllNotificationsAsRead()
    {
        auth()->user()->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    // Delete a single notification
    public function deleteNotification($notificationId)
    {
        $notification = \App\Models\Notification::findOrFail($notificationId);

        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'id' => $notificationId]);
        }

        return back()->with('success', 'Notification deleted.');
    }

    // Clear all notifications for the authenticated user
    public function clearAllNotifications()
    {
        $ids = auth()->user()->notifications()->pluck('id')->toArray();
        auth()->user()->notifications()->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'deleted' => $ids]);
        }

        return back()->with('success', 'All notifications cleared.');
    }

    // Restore a soft-deleted notification (undo)
    public function restoreNotification($notificationId)
    {
        $notification = \App\Models\Notification::withTrashed()->findOrFail($notificationId);

        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->restore();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'id' => $notificationId]);
        }

        return back()->with('success', 'Notification restored.');
    }

    // --- 6. DELETE ACCOUNT USER ---
    public function destroy(Request $request)
    {
        $user = $request->user();

        // logout dulu
        Auth::logout();

        // hapus user
        $user->delete();

        // clear session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Akun Anda telah dihapus.');
    }
}