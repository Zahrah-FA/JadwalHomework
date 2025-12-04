<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasApiController extends Controller
{
    public function index() {
        $tugas = Tugas::where('user_id', auth()->id() ?? 1)->get(); // sementara user 1
        return response()->json(['success' => true, 'data' => $tugas]);
    }

    public function show($id) {
        $t = Tugas::find($id);
        if (!$t) return response()->json(['success' => false], 404);
        return response()->json(['success' => true, 'data' => $t]);
    }

    public function store(Request $r) {
        $validated = $r->validate([
            'judul'=>'required',
            'deskripsi'=>'nullable',
            'deadline'=>'nullable|date',
            'mata_kuliah_id'=>'nullable|integer',
        ]);
        $t = Tugas::create(array_merge($validated, ['user_id' => auth()->id() ?? 1]));
        return response()->json(['success'=>true, 'data'=>$t], 201);
    }

    public function update(Request $r, $id) {
        $t = Tugas::findOrFail($id);
        $t->update($r->only(['judul','deskripsi','deadline','mata_kuliah_id']));
        return response()->json(['success'=>true, 'data'=>$t]);
    }

    public function destroy($id) {
        $t = Tugas::findOrFail($id);
        $t->delete();
        return response()->json(['success'=>true]);
    }
}
