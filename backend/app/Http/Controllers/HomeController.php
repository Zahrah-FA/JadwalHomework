<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\MataKuliah;
// Model 'Deadline' dihapus karena tidak digunakan (deadline ada di Tugas)

class HomeController extends Controller
{
    public function __construct()
    {
        // Middleware sudah benar, memastikan hanya user terautentikasi yang bisa mengakses
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user(); // Ambil user yang sedang login

        // --- 1. Ambil Data Statistik (Difilter Berdasarkan User) ---
        
        // Total Tugas (milik user ini, termasuk yang sudah selesai)
        $totalTugas = Tugas::where('user_id', $user->id)->count(); 

        // Total Mata Kuliah (milik user ini)
        $totalMataKuliah = MataKuliah::where('user_id', $user->id)->count();
        
        // Total Deadline Mendatang (Tugas belum selesai & deadline belum lewat)
        $totalDeadline = Tugas::where('user_id', $user->id)
                            ->where('is_completed', false)
                            ->where('deadline', '>', now())
                            ->count();
        
        // --- 2. Ambil Tugas Terbaru (Recent Tasks) ---
        // (Tugas belum selesai, diurutkan berdasarkan deadline terdekat)
        $recentTugas = Tugas::where('user_id', $user->id)
                            ->where('is_completed', false)
                            ->orderBy('deadline', 'asc') // Urutkan berdasarkan deadline terdekat
                            ->limit(5)
                            ->get();

        // --- 3. Render View ---
        return view('home', compact(
            'totalTugas',
            'totalMataKuliah',
            'totalDeadline',
            'recentTugas'
        ));

    }
}