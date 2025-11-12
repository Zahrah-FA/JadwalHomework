<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah; // Still useful for the dropdown options
use Illuminate\Http\Request;
use Carbon\Carbon;

class TugasController extends Controller
{
    // 1. Show the form to create a new assignment
    public function create()
    {
        // Fetch MataKuliah (for the dropdown)
        // We assume the MataKuliah model has a column named 'nama' or similar for display.
        $matakuliah = MataKuliah::where('user_id', auth()->id())->get();
 

        // Renders resources/views/create.blade.php
        return view('create', compact('matakuliah')); 
    }

    // 2. Store the new assignment in the database
    public function store(Request $request)
{
    // 1. Validation
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        'due_date' => 'required|date',
        'due_time' => 'required|date_format:H:i',
    ]);

    // 2. Gabungkan tanggal dan waktu
    $deadline = Carbon::parse($request->due_date . ' ' . $request->due_time);

    // 3. Ambil nama mata kuliah dari tabel MataKuliah
    $mataKuliah = MataKuliah::find($request->mata_kuliah_id);
    $subjectName = $mataKuliah ? $mataKuliah->nama : 'Tidak Diketahui';

    // 4. Simpan ke database
    Tugas::create([
        'judul' => $request->judul,
        'subject_name' => $subjectName, // Otomatis dari nama mata kuliah
        'deskripsi' => $request->deskripsi,
        'deadline' => $deadline,
        'mata_kuliah_id' => $request->mata_kuliah_id,
        'user_id' => auth()->id(),
        'is_completed' => false,
    ]);
    

    return redirect()->route('tugas')->with('success', 'Tugas berhasil ditambahkan!');
}
// 🆕 Tambahkan mulai dari sini
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        $matakuliah = MataKuliah::all();
        return view('tugas_edit', compact('tugas', 'matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'deskripsi' => 'nullable|string',
            'due_date' => 'required|date',
            'due_time' => 'required|date_format:H:i',
        ]);

        $tugas = Tugas::findOrFail($id);
        $deadline = \Carbon\Carbon::parse($request->due_date . ' ' . $request->due_time);

        $tugas->update([
            'judul' => $request->judul,
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'deskripsi' => $request->deskripsi,
            'deadline' => $deadline,
        ]);

        return redirect()->route('tugas')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        return redirect()->route('tugas')->with('success', 'Tugas berhasil dihapus!');
    }

    public function listTugas()
    {
        // Fetch all upcoming assignments, ordered by deadline
        $allTugas = Tugas::where('user_id', auth()->id())
            ->where('is_completed', false)
            ->where('deadline', '>=', now())
            ->orderBy('deadline', 'asc')
            ->get();

        // Process assignments to assign filter classes
        $processedTugas = $allTugas->map(function ($tugas) {
            $deadline = Carbon::parse($tugas->deadline);
            $filterClass = 'upcoming'; // Default class

            $diffInDays = now()->startOfDay()->diffInDays($deadline->startOfDay(), false);

            if ($diffInDays == 0) {
                $filterClass = 'hari-ini'; // Today
            } elseif ($diffInDays == 1) {
                $filterClass = 'besok'; // Tomorrow (Optional, but useful)
            } elseif ($deadline->isCurrentWeek()) {
                $filterClass = 'minggu-ini'; // Within this week
            } elseif ($deadline->isNextWeek()) {
                $filterClass = 'minggu-depan'; // Next week
            }

            // Also calculate the class for the specific day of the week (senin, selasa, etc.)
            $dayOfWeekClass = strtolower($deadline->translatedFormat('l')); // e.g., 'monday', 'senin'

            // Add the dynamic class and the formatted time to the object
            $tugas->filter_class = $filterClass;
            $tugas->day_class = $dayOfWeekClass;
            $tugas->time_only = $deadline->format('H:i');

            return $tugas;
        });

        

        return view('tugas', compact('processedTugas'));
    }
}