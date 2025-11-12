<?php

namespace App\Http\Controllers;

use App\Models\Tugas; 
use App\Models\MataKuliah; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user(); 

        // 1. Ambil Tugas yang Akan Datang ($upcomingTugas)
        // Ini adalah variabel yang dibutuhkan oleh dashboard.blade.php Anda.
        $upcomingTugas = Tugas::with('mataKuliah')
            ->where('user_id', $user->id) // WAJIB filter user
            ->where('is_completed', false)
            ->where('deadline', '>=', now())
            ->orderBy('deadline', 'asc')
            ->limit(5)
            ->get();
        
        // 2. Ambil data statistik tambahan
        // Meskipun view dashboard.blade.php Anda saat ini hanya menampilkan $upcomingTugas,
        // saya sertakan ini untuk mencegah error jika Anda menggunakan layout yang memerlukan data ini.
        $totalTugas = Tugas::where('user_id', $user->id)->count();
        $totalMataKuliah = MataKuliah::where('user_id', $user->id)->count();
        $totalDeadline = $upcomingTugas->count(); // Menggunakan count dari upcomingTugas yang sudah difilter

        
        // PASTIKAN MERENDER VIEW 'dashboard'
        return view('dashboard', compact(
            'upcomingTugas', 
            'totalTugas', 
            'totalMataKuliah', 
            'totalDeadline'
        ));
    }

    public function getAll(){
        $user = MataKuliah::all();
        return response()->json($user);
    }
}