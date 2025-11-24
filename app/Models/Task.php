<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'department_id',
        'creator_id',
        'status',
        'priority',
        'start_date',
        'deadline',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'end_date' => 'date',
    ];

    // Département associé
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Créateur de la tâche
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // Assignation multiple des utilisateurs
    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'task_user');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

}
