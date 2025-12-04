<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\NotificationService;

class Tugas extends Model
{
    use HasFactory;

    // --- FIX: ADD ALL COLUMNS BEING MASS ASSIGNED ---
    protected $fillable = [
        'judul',
        'deskripsi',
        'deadline',
        'priority',
        'is_completed',
        'user_id',
        'mata_kuliah_id'
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Log when a task is created
        static::created(function ($task) {
            NotificationService::log(
                $task->user_id,
                'task',
                'New Task: ' . $task->judul,
                'A new task has been added: ' . $task->judul,
                [
                    'task_id' => $task->id,
                    'deadline' => $task->deadline,
                ]
            );
        });

        // Log when a task is updated
        static::updated(function ($task) {
            $changes = [];
            if ($task->isDirty('is_completed')) {
                $changes[] = $task->is_completed ? 'marked as completed' : 'marked as incomplete';
            }
            if ($task->isDirty('judul')) {
                $changes[] = 'title changed';
            }
            if ($task->isDirty('deadline')) {
                $changes[] = 'deadline changed';
            }

            if (!empty($changes)) {
                NotificationService::log(
                    $task->user_id,
                    'task',
                    'Task Updated: ' . $task->judul,
                    'Task "' . $task->judul . '" has been ' . implode(', ', $changes),
                    [
                        'task_id' => $task->id,
                        'changes' => $changes,
                    ]
                );
            }
        });

        // Log when a task is deleted
        static::deleted(function ($task) {
            NotificationService::log(
                $task->user_id,
                'task',
                'Task Deleted: ' . $task->judul,
                'The task "' . $task->judul . '" has been deleted.',
                [
                    'task_id' => $task->id,
                ]
            );
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deadline()
    {
        // Note: This relationship name conflicts with the 'deadline' column/accessor.
        // It might be better to rename this relationship if you are using a separate Deadline model.
        return $this->hasOne(Deadline::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

}
