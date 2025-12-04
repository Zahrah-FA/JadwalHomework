<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Penjadwalan Homework</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5qG8zS7T5l7H2/c03t8Q3+Jz07X8l5Lz9tY7E9g2I8VbK8K8l6C5A9+N2i3R/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            background-color: #f5f5f5;
        }

        .content {
            margin-left: 20%;
            margin-right: 10%;
            padding: 30px;
            width: calc(100% - 250px);
        }
    </style>

</head>

<body>
    <div class="sidebar">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="sidebar-logo">

        <a href="{{ route('dashboard') }}" class="nav-item">🏠 <span>Dashboard</span></a>
        <a href="{{ route('tugas') }}" class="nav-item">🗒️ <span>Tugas</span></a>
        <a href="{{ route('matakuliah') }}" class="nav-item">📚 <span>Matakuliah</span></a>
        <a href="{{ route('deadline') }}" class="nav-item">🕒 <span>Deadline</span></a>
        <a href="{{ route('profile') }}" class="nav-item">👤 <span>Profile</span></a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item logout">🚪 <span>Log out</span></button>
        </form>
    </div>
    <div class="content">
        @yield('content')
    </div>

    {{-- Deadline Alert Modal (Big Popup) --}}
    <div class="modal fade" id="deadlineAlertModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-danger" style="border-width: 3px;">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold">⚠️ Deadline Alert</h5>
                </div>
                <div class="modal-body">
                    <div id="alertContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="dismissAlertBtn">Dismiss</button>
                    <a id="viewTaskLink" href="#" class="btn btn-primary">View Task</a>
                </div>
            </div>
        </div>
    </div>

    @php
        // Trigger deadline alert check on every page load for authenticated users
        if (auth()->check()) {
            try {
                \App\Services\NotificationService::checkDeadlineAlerts();
            } catch (\Throwable $e) {
                \Log::warning('Failed to check deadline alerts: ' . $e->getMessage());
            }
        }
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Global notifications: toasts for reminders + big popup for deadline alerts --}}
    @php
        $__app_settings = [];
        $__deadline_alerts = [];
        if (auth()->check()) {
            try {
                $__app_settings = json_decode(auth()->user()->settings ?? '{}', true) ?: [];
                // Fetch urgent deadline alerts from notifications
                $alertHours = $__app_settings['deadline_alert_hours'] ?? 24;
                $__deadline_alerts = auth()->user()->notifications()
                    ->where('type', 'deadline_alert')
                    ->whereNull('read_at')
                    ->orderBy('created_at', 'desc')
                    ->limit(1)
                    ->get()
                    ->toArray();
            } catch (\Throwable $e) {
                $__app_settings = [];
                $__deadline_alerts = [];
            }
        }
    @endphp
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                const settings = @json($__app_settings);
                const deadlineAlerts = @json($__deadline_alerts);
                const isEnabled = val => val === true || val === 1 || val === '1' || val === 'on' || val === 'true';

                // --- Show big popup for deadline alerts ---
                if (deadlineAlerts && Array.isArray(deadlineAlerts) && deadlineAlerts.length > 0) {
                    const alert = deadlineAlerts[0];
                    const data = alert.data || {};
                    
                    console.log('Showing deadline alert for task:', data.task_title);
                    
                    document.getElementById('alertContent').innerHTML = `
                        <h5 class="text-danger mb-3">Task: <strong>${data.task_title || 'Unnamed Task'}</strong></h5>
                        <p><strong>Due in:</strong> <span class="text-danger">${data.hours_until || '?'} hours</span></p>
                        <p><strong>Message:</strong> ${alert.message}</p>
                        <p class="text-muted small">Deadline: ${data.deadline ? new Date(data.deadline).toLocaleString() : 'N/A'}</p>
                    `;
                    
                    // Link to task if available
                    if (data.task_id) {
                        document.getElementById('viewTaskLink').href = '/tugas/' + data.task_id + '/edit';
                    }
                    
                    // Mark as read when dismissed
                    document.getElementById('dismissAlertBtn').addEventListener('click', function() {
                        const notificationId = alert.id;
                        // Send AJAX request to mark as read
                        fetch(`/profile/notification/${notificationId}/mark-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        }).then(response => {
                            console.log('Notification marked as read');
                            // Reload page to show next alert
                            location.reload();
                        }).catch(err => console.error('Error marking as read:', err));
                    });
                    
                    const modal = new bootstrap.Modal(document.getElementById('deadlineAlertModal'));
                    modal.show();
                } else {
                    console.log('No unread deadline alerts:', deadlineAlerts);
                }

                // --- Show toast for schedule reminders ---
                const now = new Date();
                const weekday = now.toLocaleString('en-US', { weekday: 'long' }).toLowerCase();
                const hour = now.getHours();

                const messages = [];

                if (isEnabled(settings['study_day_' + weekday])) {
                    if (isEnabled(settings['morning_reminder']) && hour >= 6 && hour < 12) {
                        messages.push('Good morning — you have study scheduled today. Check your tasks.');
                    }
                    if (isEnabled(settings['night_reminder']) && hour >= 18 && hour < 24) {
                        messages.push("Good evening — review today's schedule or prepare for tomorrow.");
                    }
                }

                if (isEnabled(settings['deadline_reminder'])) {
                    messages.push('Deadline reminders are enabled. You will be notified before deadlines.');
                }

                if (messages.length) {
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
                    const bsToast = new bootstrap.Toast(toastEl, { delay: 8000 });
                    bsToast.show();
                }
            } catch (e) {
                console.error('Global notification error', e);
            }
        });
    </script>
</body>

</html>