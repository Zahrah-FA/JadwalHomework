<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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