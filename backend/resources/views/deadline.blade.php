@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4">Deadline</h4>
    
    {{-- 🔹 Filter batas tampilan --}}
    <div class="limit-filter-options mb-4 d-flex align-items-center">
        <span class="me-2 fw-bold">Tampilkan:</span>
        @foreach ($limitOptions as $option)
            <a href="{{ route('deadline', ['limit' => $option]) }}" 
               class="btn btn-sm btn-outline-dark me-2 {{ $currentLimit == $option ? 'active bg-dark text-white' : '' }}"
               style="border-radius: 8px;">
                {{ $option }}
            </a>
        @endforeach
    </div>

    {{-- 🔹 Card daftar tugas --}}
    <div class="row">
        @foreach ($tugas as $tugasItem)
        <div class="col-12 mb-3">
            <div class="card tugas-card shadow-sm border-0 p-4 d-flex flex-row align-items-center justify-content-between"
                id="tugas-card-{{ $tugasItem->id }}"
                data-id="{{ $tugasItem->id }}"
                style="background-color:#c9d9ff; border-radius:20px; cursor:pointer;">
                
                {{-- Kiri: Checklist + Judul --}}
                <div class="d-flex align-items-center">
                    <button class="toggle-complete-btn btn btn-sm me-3 p-0" 
                            data-id="{{ $tugasItem->id }}"
                            data-completed="{{ $tugasItem->is_completed ? 'true' : 'false' }}"
                            style="width:20px; height:20px; background-color:white; border: 1px solid black; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        @if($tugasItem->is_completed)
                            <i class="fas fa-check text-dark check-icon" id="check-icon-{{ $tugasItem->id }}"></i>
                        @else
                            <i class="fas fa-check text-dark check-icon" id="check-icon-{{ $tugasItem->id }}" style="display:none;"></i>
                        @endif
                    </button>
                    <h5 class="fw-bold mb-0 {{ $tugasItem->is_completed ? 'text-muted text-decoration-line-through' : '' }}" 
                        id="title-{{ $tugasItem->id }}">
                        {{ $tugasItem->judul }}
                    </h5>
                </div>

                {{-- Kanan: Tanggal dan waktu --}}
                <div class="d-flex flex-column align-items-end">
                    <p class="mb-1 text-end">
                        Due: {{ \Carbon\Carbon::parse($tugasItem->deadline)->format('d M Y - H:i') }}
                    </p>
                    @php
                        $isUrgent = \Carbon\Carbon::now()->diffInHours($tugasItem->deadline, false) < 48 && !$tugasItem->is_completed;
                    @endphp
                    @if ($isUrgent)
                        <div class="ms-3 mt-1" style="width: 50px; height: 10px; background-color: red; border-radius: 5px;"></div>
                    @endif
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- 🔹 MODAL DETAIL TUGAS --}}
<div class="modal fade" id="detailTugasModal" tabindex="-1" aria-labelledby="detailTugasLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:15px;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="detailTugasLabel">Detail Tugas</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Judul:</strong> <span id="detailJudul"></span></p>
        <p><strong>Mata Kuliah:</strong> <span id="detailMatkul"></span></p>
        <p><strong>Deskripsi:</strong> <span id="detailDeskripsi"></span></p>
        <p><strong>Deadline:</strong> <span id="detailDeadline"></span></p>
        <p><strong>Status:</strong> <span id="detailStatus"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

{{-- 🔹 SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // ✅ Toggle checklist status (fungsi lama tetap dipertahankan)
    document.querySelectorAll('.toggle-complete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation(); // supaya klik checklist tidak buka modal
            const tugasId = this.dataset.id;
            const isCurrentlyCompleted = this.dataset.completed === 'true';

            let titleText = isCurrentlyCompleted ? 'Batalkan Penyelesaian?' : 'Tandai sebagai Selesai?';
            let confirmButtonText = isCurrentlyCompleted ? 'Ya, Batalkan' : 'Ya, Selesai';

            Swal.fire({
                title: titleText,
                text: "Status tugas akan diubah di database.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/tugas/${tugasId}/complete`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                        "Accept": "application/json"
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const cardTitle = document.getElementById(`title-${tugasId}`);
                        const checkIcon = document.getElementById(`check-icon-${tugasId}`);
                        const cardButton = document.querySelector(`.toggle-complete-btn[data-id="${tugasId}"]`);
                        cardButton.dataset.completed = data.is_completed ? "true" : "false";
                        if (data.is_completed) {
                            cardTitle.classList.add("text-muted", "text-decoration-line-through");
                            checkIcon.style.display = "block";
                        } else {
                            cardTitle.classList.remove("text-muted", "text-decoration-line-through");
                            checkIcon.style.display = "none";
                        }
                        Swal.fire("Sukses!", data.message, "success");
                    } else {
                        Swal.fire("Gagal!", data.message, "error");
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire("Error!", "Terjadi kesalahan saat menghubungi server.", "error");
                });
                }
            });
        });
    });

    // ✅ Klik card untuk menampilkan modal detail
    document.querySelectorAll('.tugas-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.classList.contains('toggle-complete-btn') || e.target.closest('.toggle-complete-btn')) return;

            const tugasId = this.dataset.id;

            fetch(`/tugas/${tugasId}/detail`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('detailJudul').textContent = data.data.judul;
                        document.getElementById('detailMatkul').textContent = data.data.mata_kuliah;
                        document.getElementById('detailDeskripsi').textContent = data.data.deskripsi;
                        document.getElementById('detailDeadline').textContent = data.data.deadline;
                        document.getElementById('detailStatus').textContent = data.data.status;

                        const modal = new bootstrap.Modal(document.getElementById('detailTugasModal'));
                        modal.show();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Gagal mengambil detail tugas.', 'error'));
        });
    });
    // ✅ Jika URL memiliki parameter ?showDetail=[id], langsung buka modal detail
    const urlParams = new URLSearchParams(window.location.search);
    const showDetailId = urlParams.get('showDetail');
    if (showDetailId) {
    fetch(`/tugas/${showDetailId}/detail`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Isi data ke modal
                document.getElementById('detailJudul').textContent = data.data.judul;
                document.getElementById('detailMatkul').textContent = data.data.mata_kuliah;
                document.getElementById('detailDeskripsi').textContent = data.data.deskripsi;
                document.getElementById('detailDeadline').textContent = data.data.deadline;
                document.getElementById('detailStatus').textContent = data.data.status;

                // Tampilkan modal
                const modal = new bootstrap.Modal(document.getElementById('detailTugasModal'));
                modal.show();

                // Scroll otomatis ke card-nya juga
                const target = document.getElementById(`tugas-card-${showDetailId}`);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.style.boxShadow = "0 0 10px 3px rgba(0, 123, 255, 0.6)";
                    setTimeout(() => target.style.boxShadow = "none", 2000);
                }
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Gagal mengambil detail tugas.', 'error'));
}

    // ✅ Tambahan: scroll otomatis setelah halaman benar-benar siap
    const params = new URLSearchParams(window.location.search);
    const scrollToId = params.get('scrollTo');
    if (scrollToId) {
        setTimeout(() => {
            const target = document.getElementById(scrollToId);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.style.boxShadow = "0 0 10px 3px rgba(0, 123, 255, 0.6)";
                target.style.transition = "box-shadow 0.5s ease-in-out";
                setTimeout(() => target.style.boxShadow = "none", 2000);
            }
        }, 800);
    }
});
</script>
<style>
    html {
        scroll-behavior: smooth;
    }
</style>
@endsection
