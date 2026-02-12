<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Action extends Model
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

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'action_user');
    }
}

