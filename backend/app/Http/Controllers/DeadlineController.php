<?php

namespace App\Http\Controllers;

use App\Models\Tugas; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class DeadlineController extends Controller
{
    public function index(Request $request) // Tambahkan parameter Request $request
    {
        // Tentukan batas (limit) tampilan
        // Ambil nilai 'limit' dari URL, jika tidak ada, gunakan default 5
        $limit = $request->input('limit', 5); 
        
        // Pastikan nilai limit adalah salah satu dari opsi yang diperbolehkan
        $allowedLimits = [5, 10, 25, 50];
        if (!in_array((int)$limit, $allowedLimits)) {
            $limit = 5; // Kembalikan ke default jika input tidak valid
        }

        // Ambil semua tugas yang terlampir pada user yang sedang login
        $tugas = Tugas::where('user_id', auth()->id()) 
            ->orderBy('is_completed', 'asc') // Tugas belum selesai di atas
            ->orderBy('deadline', 'asc') // Urutkan berdasarkan deadline terdekat (asc)
            ->limit($limit) // Terapkan batasan jumlah data
            ->get();
        
        // Kirim data tugas DAN batas yang sedang aktif ke view
        return view('deadline', [
            'tugas' => $tugas,
            'currentLimit' => (int)$limit, // Kirim batas aktif untuk penandaan di view
            'limitOptions' => $allowedLimits, // Kirim semua opsi untuk tombol
        ]);
    }

    // 2. TAMBAHKAN METODE MARK AS COMPLETED (untuk AJAX/POST request)
    public function markAsCompleted(Tugas $tugas)
    {
        // Security check: Pastikan user yang sedang login adalah pemilik tugas
        if ($tugas->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        // Toggle status: Balik nilai boolean is_completed
        $newStatus = !$tugas->is_completed;
        
        $tugas->is_completed = $newStatus;
        $tugas->save();

        $message = $newStatus ? 'Tugas berhasil diselesaikan! 🎉' : 'Status tugas dikembalikan menjadi belum selesai.';

        return response()->json([
        'success' => true,
        'is_completed' => $tugas->is_completed,
        'message' => $tugas->is_completed 
            ? 'Tugas berhasil diselesaikan!' 
            : 'Status tugas dikembalikan menjadi belum selesai.',
        ]);
    }
    public function show($id)
    {
    $tugas = \App\Models\Tugas::with('mataKuliah')->find($id);

    if (!$tugas) {
        return response()->json(['success' => false, 'message' => 'Tugas tidak ditemukan'], 404);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'judul' => $tugas->judul,
            'mata_kuliah' => $tugas->mataKuliah->nama ?? 'Tanpa Mata Kuliah',
            'deskripsi' => $tugas->deskripsi ?: '-',
            'deadline' => \Carbon\Carbon::parse($tugas->deadline)->format('d M Y - H:i'),
            'status' => $tugas->is_completed ? 'Selesai ✅' : 'Belum Selesai ⏳',
        ],
    ]);
    }
}