@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4">Profile</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" id="profileUpdateForm">
        @csrf
        <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-light d-inline-block text-uppercase"
                     style="width:100px; height:100px; line-height:100px; font-size:2.5rem;">
                    {{ substr($user->username, 0, 1) }}
                </div>
                <h5 class="mt-2">{{ $user->username }}</h5>
                <p class="text-muted small">Email: {{ $user->email }}</p>
            </div>

            {{-- USERNAME --}}
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       id="usernameField"
                       class="form-control profile-input"
                       value="{{ old('username', $user->username) }}"
                       readonly>
                @error('username')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- EMAIL --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       id="emailField"
                       class="form-control profile-input"
                       value="{{ old('email', $user->email) }}"
                       readonly>
                @error('email')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- TOMBOL EDIT / SAVE --}}
            <div class="d-flex justify-content-end align-items-center mt-3">
                <button type="button" id="editBtn" class="btn btn-secondary me-2">Edit</button>
                <button type="submit" id="saveBtn" class="btn btn-primary d-none"
                        style="background-color:#000; border:none;">
                    Save
                </button>
            </div>
        </div>
    </form>

    {{-- Delete Account (di luar form update) --}}
    <div class="mb-4">
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun? Semua data tugas akan hilang.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Account</button>
        </form>
    </div>

    {{-- SCHEDULE / NOTIFICATION / STATS (tetap tampil) --}}
    <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
        <h5 class="fw-bold">Schedule settings</h5>
        <a href="{{ route('profile.settings') }}" class="btn btn-link text-decoration-none text-start text-dark">
            Manage study days and reminders
        </a>
    </div>

    <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
        <h5 class="fw-bold">Notification History</h5>
        <a href="{{ route('profile.notification.history') }}" class="btn btn-link text-decoration-none text-start text-dark">
            Manage Notification History
        </a>
    </div>

    <div class="row text-center mt-4">
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-light">
                <p class="mb-0 text-muted">Total Tugas</p>
                <h4 class="fw-bold">{{ $tugasSelesai + $tugasTersisa }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-success-subtle">
                <p class="mb-0 text-muted">Selesai</p>
                <h4 class="fw-bold text-success">{{ $tugasSelesai }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-danger-subtle">
                <p class="mb-0 text-muted">Tersisa</p>
                <h4 class="fw-bold text-danger">{{ $tugasTersisa }}</h4>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const inputs  = document.querySelectorAll('.profile-input');

    function setEditMode(enabled) {
        inputs.forEach(inp => inp.readOnly = !enabled);

        if (enabled) {
            editBtn.classList.add('d-none');
            saveBtn.classList.remove('d-none');
        } else {
            editBtn.classList.remove('d-none');
            saveBtn.classList.add('d-none');
        }
    }

    editBtn.addEventListener('click', function () {
        setEditMode(true);
    });
    
    // --- Toast / Popup notification based on schedule settings ---
    try {
        const settings = @json($settings ?? []);

        // helper to check truthy setting values (handles '1', 1, 'on', true)
        const isEnabled = val => val === true || val === 1 || val === '1' || val === 'on' || val === 'true';

        const now = new Date();
        const weekday = now.toLocaleString('en-US', { weekday: 'long' }).toLowerCase();
        const hour = now.getHours();

        const messages = [];

        // If today is an active study day
        if (isEnabled(settings['study_day_' + weekday])) {
            // Morning reminder (we treat morning as 6-11)
            if (isEnabled(settings['morning_reminder']) && hour >= 6 && hour < 12) {
                messages.push('Good morning — you have study scheduled today. Check your tasks.');
            }

            // Night reminder (treat as 18-23)
            if (isEnabled(settings['night_reminder']) && hour >= 18 && hour < 24) {
                messages.push('Good evening — review today\'s schedule or prepare for tomorrow.');
            }
        }

        // Deadline reminder (show a notice that deadline reminders are active)
        if (isEnabled(settings['deadline_reminder'])) {
            messages.push('Deadline reminders are enabled. You will be notified before deadlines.');
        }

        if (messages.length) {
            // create toast container if it doesn't exist
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'position-fixed bottom-0 end-0 p-3';
                container.style.zIndex = 1080;
                document.body.appendChild(container);
            }

            const toastEl = document.createElement('div');
            toastEl.className = 'toast align-items-center text-bg-primary border-0';
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');
            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">${messages.join('<br>')}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;

            container.appendChild(toastEl);

            // show using bootstrap toast
            const bsToast = new bootstrap.Toast(toastEl, { delay: 8000 });
            bsToast.show();
        }
    } catch (e) {
        // fail silently if JSON or bootstrap not available
        console.error('Notification toast error', e);
    }
});
</script>
@endsection
