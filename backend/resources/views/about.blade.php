@extends('layouts.public')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Tentang Penjadwalan Homework</h1>
        <p class="text-muted">
            Website ini dirancang untuk membantu mahasiswa mengatur waktu dan menyelesaikan tugas tepat waktu.
            Dengan fitur pengingat otomatis, penjadwalan tugas, dan statistik produktivitas, pengguna bisa lebih
            disiplin dan efisien dalam belajar.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3 class="text-secondary mb-3">🎯 Tujuan</h3>
                    <p>
                        <strong>Penjadwalan Homework</strong> bertujuan membantu mahasiswa dalam mencatat, memantau,
                        dan menyelesaikan tugas dengan manajemen waktu yang baik dan terstruktur.
                    </p>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3 class="text-secondary mb-3">⚙️ Fitur Utama</h3>
                    <ul>
                        <li>📅 <strong>Penjadwalan Tugas</strong> — Menambahkan dan mengelola daftar tugas berdasarkan mata kuliah.</li>
                        <li>⏰ <strong>Pengingat Otomatis</strong> — Notifikasi sebelum deadline agar tidak ada tugas yang terlewat.</li>
                        <li>📊 <strong>Statistik Produktivitas</strong> — Melihat progres penyelesaian tugas secara visual.</li>
                        <li>👩‍💻 <strong>Manajemen Multi-User</strong> — Setiap pengguna memiliki data tugas dan mata kuliah sendiri.</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="text-secondary mb-3">👩‍💻 Tentang Pembuat</h3>
                    <p>
                        Website ini dikembangkan oleh <strong> Tim 9 </strong> sebagai bagian dari proyek akademik berbasis Laravel
                        dengan tujuan meningkatkan efisiensi dan produktivitas mahasiswa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
