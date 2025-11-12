<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard() {
        return view('dashboard');
    }

    public function tugas() {
        return view('tugas');
    }

    public function matakuliah() {
        return view('matakuliah');
    }

    public function deadline() {
        return view('deadline');
    }

    public function profile() {
        return view('profile');
    }

    public function logout() {
        return redirect('login'); // ubah ke halaman login kamu
    }
}
