@extends('layouts.app')
@php($pageTitle = 'Mata Kuliah')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-3">Mata Kuliah</h4>
            <button onclick="window.location='{{ route('matakuliah.create') }}'" 
                    style="padding:10px 15px; border:none; border-radius:10px; background:#dcdcdc;">
                + Add New Matakuliah
            </button>
        </div>
        <button id="openReportModalBtn"
                style="padding:10px 15px; border:none; border-radius:10px; background:#a0c4ff; margin-left:10px;">
            Report
        </button>
    </div>

 
    <div class="row">
        @foreach ($mataKuliah as $mk)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 p-3 matkul-card"
                 style="background-color:#c9d9ff; border-radius:20px; cursor:pointer;"
                 data-id="{{ $mk->id }}"
                 data-nama="{{ $mk->nama }}"
                 data-kode="{{ $mk->kode }}"
                 data-sks="{{ $mk->sks }}"
                 data-progress="{{ $mk->percentage }}"
                 data-completed="{{ $mk->completed_count }}"
                 data-total="{{ $mk->total_count }}">
                
                <div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $mk->nama }}</h5>
                    <p class="mb-2 text-muted" style="font-size: 0.9rem;">
                        Kode: {{ $mk->kode }} ({{ $mk->sks }} SKS)
                    </p> 
                </div>

                <p>{{ $mk->completed_count }} / {{ $mk->total_count }} tugas selesai</p>
                
                <div class="d-flex align-items-center justify-content-between">
                    <div class="progress flex-grow-1 me-3" style="height:10px; background-color:#f0f0f0; border-radius:10px;">
                        <div class="progress-bar" role="progressbar"
                            style="width: {{ $mk->percentage }}%; background-color:#000; border-radius:10px;">
                        </div>
                    </div>
                    <div class="rounded-circle bg-white text-center fw-bold" 
                         style="width:45px; height:45px; line-height:45px;">
                        {{ $mk->percentage }}%
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Detail Mata Kuliah -->
<div class="modal fade" id="detailMatkulModal" tabindex="-1" aria-labelledby="detailMatkulLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:15px;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="detailMatkulLabel">Detail Mata Kuliah</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Nama:</strong> <span id="detailNama"></span></p>
        <p><strong>Kode:</strong> <span id="detailKode"></span></p>
        <p><strong>SKS:</strong> <span id="detailSks"></span></p>
        <p><strong>Progress:</strong> <span id="detailProgress"></span>%</p>
        <p><strong>Tugas Selesai:</strong> <span id="detailCompleted"></span>/<span id="detailTotal"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-warning" id="editMatkulBtn">Edit</button>
        <button class="btn btn-danger" id="deleteMatkulBtn">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Mata Kuliah -->
<div class="modal fade" id="editMatkulModal" tabindex="-1" aria-labelledby="editMatkulLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:15px;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editMatkulLabel">Edit Mata Kuliah</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editMatkulForm">
            @csrf
            @method('PUT')
            <input type="hidden" id="editMatkulId">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                <input type="text" id="editNamaMatkul" class="form-control" required>
                <small id="duplicateWarning" class="text-danger d-none">⚠️ Nama mata kuliah sudah ada!</small>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode</label>
                <input type="text" id="editKodeMatkul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">SKS</label>
                <input type="number" id="editSksMatkul" class="form-control" required min="1" max="6">
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" id="saveEditBtn">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Report -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius:15px;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Laporan Mata Kuliah</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="fw-semibold mb-2">Pilih Mata Kuliah:</label>
        <select id="reportMatkulSelect" class="form-select mb-4">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach ($mataKuliah as $mk)
                <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
            @endforeach
        </select>

        <!-- Tempat hasil tugas -->
        <div id="reportResult"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedMatkulId = null;
    const duplicateWarning = document.getElementById('duplicateWarning');
    const saveBtn = document.getElementById('saveEditBtn');

    // 🟢 Klik card matkul → buka modal detail
    document.querySelectorAll('.matkul-card').forEach(card => {
        card.addEventListener('click', function() {
            selectedMatkulId = this.dataset.id;

            document.getElementById('detailNama').textContent = this.dataset.nama;
            document.getElementById('detailKode').textContent = this.dataset.kode;
            document.getElementById('detailSks').textContent = this.dataset.sks;
            document.getElementById('detailProgress').textContent = this.dataset.progress;
            document.getElementById('detailCompleted').textContent = this.dataset.completed;
            document.getElementById('detailTotal').textContent = this.dataset.total;

            const modal = new bootstrap.Modal(document.getElementById('detailMatkulModal'));
            modal.show();
        });
    });

    // 🟠 Edit matkul dari modal detail
    document.getElementById('editMatkulBtn').addEventListener('click', function() {
        const id = selectedMatkulId;
        document.getElementById('editMatkulId').value = id;
        document.getElementById('editNamaMatkul').value = document.getElementById('detailNama').textContent;
        document.getElementById('editKodeMatkul').value = document.getElementById('detailKode').textContent;
        document.getElementById('editSksMatkul').value = document.getElementById('detailSks').textContent;
        duplicateWarning.classList.add('d-none');
        bootstrap.Modal.getInstance(document.getElementById('detailMatkulModal')).hide();
        new bootstrap.Modal(document.getElementById('editMatkulModal')).show();
    });

    // 🔍 Cek duplikasi nama matkul secara real-time
    document.getElementById('editNamaMatkul').addEventListener('input', function() {
        const nama = this.value.trim();
        const id = document.getElementById('editMatkulId').value;

        if (nama.length > 0) {
            fetch(`/matakuliah/check-duplicate?nama=${encodeURIComponent(nama)}&id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        duplicateWarning.classList.remove('d-none');
                        saveBtn.disabled = true;
                    } else {
                        duplicateWarning.classList.add('d-none');
                        saveBtn.disabled = false;
                    }
                });
        } else {
            duplicateWarning.classList.add('d-none');
            saveBtn.disabled = false;
        }
    });

    // 🔵 Simpan perubahan
    saveBtn.addEventListener('click', function() {
        const id = document.getElementById('editMatkulId').value;
        const nama = document.getElementById('editNamaMatkul').value;
        const kode = document.getElementById('editKodeMatkul').value;
        const sks = document.getElementById('editSksMatkul').value;

        fetch(`/matakuliah/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ nama, kode, sks })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update data di card tanpa reload
                const id = document.getElementById('editMatkulId').value;
                const nama = document.getElementById('editNamaMatkul').value;
                const kode = document.getElementById('editKodeMatkul').value;
                const sks = document.getElementById('editSksMatkul').value;

                // Cari card berdasarkan ID
                const card = document.querySelector(`.matkul-card[data-id="${id}"]`);
                if (card) {
                    // Update atribut data
                    card.dataset.nama = nama;
                    card.dataset.kode = kode;
                    card.dataset.sks = sks;

                    // Update tampilan teks di dalam card
                    card.querySelector('h5').textContent = nama;
                    card.querySelector('p.text-muted').textContent = `Kode: ${kode} (${sks} SKS)`;
                }

                // Tutup modal edit
                const editModal = bootstrap.Modal.getInstance(document.getElementById('editMatkulModal'));
                editModal.hide();

                Swal.fire('Berhasil', data.message, 'success');
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Terjadi kesalahan server.', 'error'));
    });

    // 🔴 Hapus matkul
    document.getElementById('deleteMatkulBtn').addEventListener('click', function() {
        const id = selectedMatkulId;
        Swal.fire({
            title: 'Yakin ingin menghapus mata kuliah ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/matakuliah/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Terjadi kesalahan server.', 'error'));
            }
        });
    });
    // 🟣 REPORT FEATURE
    document.getElementById('openReportModalBtn').addEventListener('click', function() {
        new bootstrap.Modal(document.getElementById('reportModal')).show();
    });
    document.getElementById('reportMatkulSelect').addEventListener('change', function() {
        const matkulId = this.value;
        const resultDiv = document.getElementById('reportResult');
        resultDiv.innerHTML = '';

        if (!matkulId) return;

        fetch(`/matakuliah/${matkulId}/report`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.tugas.length === 0) {
                        resultDiv.innerHTML = `<p class="text-center text-muted">Belum ada tugas yang diselesaikan.</p>`;
                    } else {
                        let table = `
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul Tugas</th>
                                        <th>Deskripsi</th>
                                        <th>Deadline</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;
                        data.tugas.forEach(t => {
                            table += `
                                <tr>
                                    <td>${t.judul}</td>
                                    <td>${t.deskripsi ?? '-'}</td>
                                    <td>${t.deadline}</td>
                                </tr>
                            `;
                        });
                        table += `</tbody></table>
                            <div class="text-end mt-3">
                                <a href="/matakuliah/${matkulId}/report/pdf" class="btn btn-danger">
                                    <i class="fa fa-file-pdf"></i> Simpan PDF
                                </a>
                            </div>
                        `;
                        resultDiv.innerHTML = table;
                    }
                } else {
                    resultDiv.innerHTML = `<p class="text-danger">${data.message}</p>`;
                }
            })
            .catch(() => resultDiv.innerHTML = `<p class="text-danger">Gagal memuat data.</p>`);
    });
});
</script>
@endsection
