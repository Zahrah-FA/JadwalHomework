@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('profile') }}" 
       class="btn btn-light d-flex align-items-center mb-4" 
       style="border-radius: 10px; padding: 5px 10px; width: fit-content; border: 1px solid #ddd;">
        {{-- Asumsi Anda menggunakan Font Awesome untuk ikon panah (fas fa-arrow-left) --}}
        <i class="fas fa-arrow-left me-2 text-dark"></i> 
        <span class="text-dark fw-normal">Back to Profile</span>
    </a>
    <h4 class="mb-4">Notification History</h4>

    <div class="btn-group mb-4" role="group">
        <a href="{{ route('profile.settings') }}" class="btn btn-outline-primary">Setting</a>
        {{-- Tombol History mengarah ke diri sendiri --}}
        <a href="{{ route('profile.notification.history') }}" class="btn btn-primary">History</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Notification history</h5>
        <div>
            @if ($notifications->count() > 0)
                <form method="POST" action="{{ route('profile.notification.markAllRead') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary me-2">Mark all read</button>
                </form>

                <form method="POST" action="{{ route('profile.notification.clearAll') }}" style="display:inline;" onsubmit="return confirm('Clear ALL notifications? This cannot be undone.');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Clear all</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Filter buttons --}}
    <div class="btn-group mb-3" role="group">
        <a href="{{ route('profile.notification.history') }}" class="btn btn-sm {{ !$currentFilter ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
        <a href="{{ route('profile.notification.history', ['type' => 'deadline_alert']) }}" class="btn btn-sm {{ $currentFilter === 'deadline_alert' ? 'btn-primary' : 'btn-outline-secondary' }}">Deadline Alerts</a>
        <a href="{{ route('profile.notification.history', ['type' => 'task']) }}" class="btn btn-sm {{ $currentFilter === 'task' ? 'btn-primary' : 'btn-outline-secondary' }}">Tasks</a>
        <a href="{{ route('profile.notification.history', ['type' => 'reminder']) }}" class="btn btn-sm {{ $currentFilter === 'reminder' ? 'btn-primary' : 'btn-outline-secondary' }}">Reminders</a>
        <a href="{{ route('profile.notification.history', ['type' => 'setting']) }}" class="btn btn-sm {{ $currentFilter === 'setting' ? 'btn-primary' : 'btn-outline-secondary' }}">Settings</a>
    </div>

    @forelse ($notifications as $notification)
        <div class="card shadow-sm border-0 p-3 mb-3" style="background-color:#c9d9ff; border-radius:15px;">
            <div class="d-flex justify-content-between align-items-start">
                <div style="flex: 1;">
                    <p class="fw-bold mb-1">{{ $notification->title }}</p>
                    <p class="mb-1">{{ $notification->message }}</p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-info">{{ ucfirst($notification->type) }}</span>
                        @if (!$notification->isRead())
                            <span class="badge bg-warning text-dark">New</span>
                        @endif
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end gap-2">
                    @if (!$notification->isRead())
                            <button type="button" class="btn btn-sm btn-outline-primary ajax-mark-read" data-id="{{ $notification->id }}" data-action="{{ route('profile.notification.markRead', $notification->id) }}">Mark read</button>
                    @endif

                        <button type="button" class="btn btn-sm btn-outline-danger ajax-delete" data-id="{{ $notification->id }}" data-action="{{ route('profile.notification.delete', $notification->id) }}">Delete</button>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center mt-4 text-muted">No notifications yet. Your reminders and alerts will appear here.</p>
    @endforelse

    {{-- Pagination --}}
    @if ($notifications->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const postJSON = (url, body={}) => fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify(body)
        }).then(r => r.json());

        // Mark single as read
        document.querySelectorAll('.ajax-mark-read').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const url = this.dataset.action;
                const card = document.querySelector('.notification-card[data-id="' + id + '"]');
                postJSON(url).then(res => {
                    if (res.success) {
                        const badge = card.querySelector('.new-badge');
                        if (badge) badge.remove();
                        this.remove();
                    }
                }).catch(console.error);
            });
        });

        // Delete single with undo
        const deletedCache = {};
        document.querySelectorAll('.ajax-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!confirm('Delete this notification?')) return;
                const id = this.dataset.id;
                const url = this.dataset.action;
                const card = document.querySelector('.notification-card[data-id="' + id + '"]');
                deletedCache[id] = card.outerHTML;
                card.style.display = 'none';

                postJSON(url).then(res => {
                    if (res.success) {
                        showUndoToast(id, [id]);
                    } else {
                        card.style.display = '';
                    }
                }).catch(err => {
                    console.error(err);
                    card.style.display = '';
                });
            });
        });

        // Mark all read (AJAX)
        const btnMarkAll = document.querySelector('form[action="' + '{{ route('profile.notification.markAllRead') }}' + '"] button');
        if (btnMarkAll) {
            btnMarkAll.addEventListener('click', function (e) {
                e.preventDefault();
                const form = this.closest('form');
                postJSON(form.action).then(res => {
                    if (res.success) {
                        document.querySelectorAll('.new-badge').forEach(b => b.remove());
                        document.querySelectorAll('.ajax-mark-read').forEach(b => b.remove());
                    }
                }).catch(console.error);
            });
        }

        // Clear all (AJAX) with undo
        const btnClearAll = document.querySelector('form[action="' + '{{ route('profile.notification.clearAll') }}' + '"] button');
        if (btnClearAll) {
            btnClearAll.addEventListener('click', function (e) {
                e.preventDefault();
                if (!confirm('Clear ALL notifications? This cannot be undone.')) return;
                const form = this.closest('form');
                const ids = [];
                document.querySelectorAll('.notification-card').forEach(card => {
                    const id = card.dataset.id;
                    ids.push(id);
                    deletedCache[id] = card.outerHTML;
                    card.style.display = 'none';
                });

                postJSON(form.action).then(res => {
                    if (res.success) {
                        showUndoToast('all', res.deleted || ids);
                    } else {
                        document.querySelectorAll('.notification-card').forEach(card => card.style.display = '');
                    }
                }).catch(err => {
                    console.error(err);
                    document.querySelectorAll('.notification-card').forEach(card => card.style.display = '');
                });
            });
        }

        // Undo toast UI
        function showUndoToast(key, ids) {
            let container = document.getElementById('undo-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'undo-toast-container';
                container.className = 'position-fixed bottom-0 start-0 p-3';
                container.style.zIndex = 1090;
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-bg-dark border-0 show';
            toast.style.minWidth = '280px';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">Deleted notification${ids.length>1 ? 's' : ''} — <button class="btn btn-sm btn-link undo-btn">Undo</button></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Close"></button>
                </div>
            `;

            container.appendChild(toast);

            const undoBtn = toast.querySelector('.undo-btn');
            undoBtn.addEventListener('click', function () {
                Promise.all(ids.map(id => postJSON('/profile/notification/' + id + '/restore')))
                    .then(results => {
                        ids.forEach(id => {
                            const html = deletedCache[id];
                            if (html) {
                                const wrapper = document.createElement('div');
                                wrapper.innerHTML = html;
                                const first = document.querySelector('.notification-card');
                                if (first) first.parentNode.insertBefore(wrapper.firstElementChild, first);
                                else document.querySelector('.container').appendChild(wrapper.firstElementChild);
                                delete deletedCache[id];
                            }
                        });
                        toast.remove();
                    }).catch(err => console.error(err));
            });

            setTimeout(() => { try { toast.remove(); } catch(e){} }, 8000);
        }

    });
    </script>
@endsection