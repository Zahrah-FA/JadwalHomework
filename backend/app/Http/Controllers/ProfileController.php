<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        
        // Asumsi data settings disimpan di kolom 'settings' (JSON) atau model terpisah.
        // Untuk kesederhanaan, kita anggap ada kolom 'settings' JSON di tabel users.
        $settings = $user->settings ?? []; 
        
        // Ambil data Tugas untuk statistik (Selesai vs Tersisa)
        $totalTugas = $user->tugas->count();
        $tugasSelesai = $user->tugas->where('is_completed', true)->count();
        $tugasTersisa = $totalTugas - $tugasSelesai;
        
        return view('profile.index', compact('user', 'settings', 'tugasSelesai', 'tugasTersisa'));
    }

    // --- 2. UPDATE DATA PROFILE UTAMA (Username, Email, Nim) ---
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => 'required|string|max:255',
            // Pastikan email unik, kecuali email milik user yang sedang diedit
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)], 
            'nim' => 'nullable|string|max:20', // Asumsi kolom 'nim' ada di tabel users
        ]);

        $user->username = $request->username;
        $user->email = $request->email;
        $user->nim = $request->nim;
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profile berhasil diperbarui!');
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
    public function showNotificationHistory()
    {
        // Asumsi notifikasi disimpan di tabel terpisah (notifications) atau melalui library
        // Untuk contoh sederhana, kita bisa hardcode atau fetch dari model 'Notification'
        
        // $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        $notifications = [
            (object)['message' => 'deep learning assignments take less than 2 hours', 'time' => '2 hours ago', 'status' => 'New'],
            (object)['message' => 'New task added: Data Mining', 'time' => '1 day ago', 'status' => 'Read'],
        ];

        return view('profile.notification_history', compact('notifications'));
    }
}