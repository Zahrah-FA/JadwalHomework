<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MataKuliahController extends Controller
{
    // 🟢 TAMPILKAN SEMUA MATA KULIAH
    public function index()
    {
        $mataKuliah = MataKuliah::where('user_id', auth()->id())->get();

        // Hitung persentase penyelesaian tugas
        foreach ($mataKuliah as $mk) {
            $total = $mk->tugas->count();
            $completed = $mk->tugas->where('is_completed', true)->count();
            $mk->completed_count = $completed;
            $mk->total_count = $total;
            $mk->percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
        }

        return view('matakuliah', compact('mataKuliah'));
    }

    // 🟡 FORM TAMBAH MATA KULIAH
    public function create()
    {
        return view('matakuliah.create');
    }

    // 🟠 SIMPAN MATA KULIAH BARU
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'nama' => 'required|string|max:255|unique:mata_kuliahs,nama',
            'kode' => 'required|string|max:10|unique:mata_kuliahs,kode',
            'sks'  => 'required|integer|min:1|max:9',
        ], [
            'nama.unique' => 'Nama mata kuliah sudah ada!',
            'kode.unique' => 'Kode mata kuliah sudah digunakan!',
        ]);

        MataKuliah::create([
            'nama'    => $request->nama,
            'kode'    => $request->kode,
            'sks'     => $request->sks,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('matakuliah')
                         ->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    // 🟢 AMBIL DATA UNTUK EDIT
    public function edit($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        return response()->json($matkul);
    }

    // 🟣 UPDATE DATA MATA KULIAH
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:mata_kuliahs,nama,' . $id,
            'kode' => 'required|string|max:10|unique:mata_kuliahs,kode,' . $id,
            'sks'  => 'required|integer|min:1|max:9',
        ], [
            'nama.unique' => 'Nama mata kuliah sudah digunakan!',
            'kode.unique' => 'Kode mata kuliah sudah digunakan!',
        ]);

        $matkul = MataKuliah::findOrFail($id);
        $matkul->update([
            'nama' => $request->nama,
            'kode' => $request->kode,
            'sks'  => $request->sks,
        ]);

        return response()->json(['success' => true, 'message' => 'Mata kuliah berhasil diperbarui.']);
    }

    // 🔴 HAPUS MATA KULIAH
    public function destroy($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        $matkul->delete();

        return response()->json(['success' => true, 'message' => 'Mata kuliah berhasil dihapus.']);
    }

    // 🔍 CEK DUPLIKASI NAMA
    public function checkDuplicate(Request $request)
    {
        $nama = $request->get('nama');
        $id = $request->get('id');

        $exists = MataKuliah::where('nama', $nama)
                    ->when($id, fn($q) => $q->where('id', '!=', $id))
                    ->exists();

        return response()->json(['exists' => $exists]);
    }

    // 📊 AMBIL DATA REPORT
    public function report($id)
    {
        $matkul = MataKuliah::find($id);
        if (!$matkul) {
            return response()->json(['success' => false, 'message' => 'Mata kuliah tidak ditemukan']);
        }

        $tugas = Tugas::where('mata_kuliah_id', $id)
            ->where('is_completed', true)
            ->orderBy('deadline', 'asc')
            ->get(['judul', 'deskripsi', 'deadline']);

        return response()->json([
            'success' => true,
            'tugas' => $tugas->map(fn($t) => [
                'judul' => $t->judul,
                'deskripsi' => $t->deskripsi,
                'deadline' => \Carbon\Carbon::parse($t->deadline)->format('d M Y - H:i'),
            ]),
        ]);
    }

    // 🧾 EXPORT PDF REPORT
    public function downloadPdf($id)
    {
        $matkul = MataKuliah::find($id);
        $tugas = Tugas::where('mata_kuliah_id', $id)
            ->where('is_completed', true)
            ->orderBy('deadline', 'asc')
            ->get();

        $pdf = Pdf::loadView('report.matakuliah', compact('matkul', 'tugas'));
        return $pdf->download('Report_' . $matkul->nama . '.pdf');
    }
}
