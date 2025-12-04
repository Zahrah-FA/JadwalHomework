<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Log a notification for a user
     */
    public static function log($user_id, $type, $title, $message, $data = null)
    {
        return Notification::create([
            'user_id' => $user_id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Check for upcoming deadlines and create alerts
     */
    public static function checkDeadlineAlerts()
    {
        $users = \App\Models\User::all();

        foreach ($users as $user) {
            try {
                $settings = json_decode($user->settings ?? '{}', true) ?: [];
                $alertHours = isset($settings['deadline_alert_hours']) ? (int)$settings['deadline_alert_hours'] : 24;

                // Find tasks due within alert hours
                $now = now();
                $alertUntil = $now->copy()->addHours($alertHours);

                $upcomingTasks = $user->tugas()
                    ->whereNotNull('deadline')
                    ->whereBetween('deadline', [$now, $alertUntil])
                    ->where('is_completed', false)
                    ->get();

                foreach ($upcomingTasks as $task) {
                    $hoursUntil = $now->diffInHours($task->deadline, false);

                    if ($hoursUntil > 0) {
                        // Check if we already logged an alert for this task in the last hour
                        $existingAlert = Notification::where('user_id', $user->id)
                            ->where('type', 'deadline_alert')
                            ->where('data->task_id', $task->id)
                            ->where('created_at', '>', $now->copy()->subHour())
                            ->first();

                        if (!$existingAlert) {
                            self::log(
                                $user->id,
                                'deadline_alert',
                                'Deadline Alert: ' . $task->judul,
                                'Task "' . $task->judul . '" is due in ' . round($hoursUntil) . ' hours.',
                                [
                                    'task_id' => $task->id,
                                    'task_title' => $task->judul,
                                    'hours_until' => round($hoursUntil),
                                    'deadline' => $task->deadline,
                                ]
                            );
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('Error checking deadline alerts for user ' . $user->id . ': ' . $e->getMessage());
            }
        }
    }

    /**
     * Delete notifications older than 7 days
     */
    public static function pruneOldNotifications()
    {
        Notification::where('created_at', '<', now()->subDays(7))->delete();
    }
}
