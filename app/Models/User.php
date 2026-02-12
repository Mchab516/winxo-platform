<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tâches assignées à cet utilisateur (table pivot task_user)
     */
    public function tasksAssigned()
    {
        return $this->belongsToMany(Task::class, 'task_user');
    }

    /**
     * Tâches créées par cet utilisateur
     */
    public function tasksCreated()
    {
        return $this->hasMany(Task::class, 'creator_id');
    }

    public function taskComments()
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Actions assignées à cet utilisateur (table pivot action_user)
     */
    public function actionsAssigned()
    {
        return $this->belongsToMany(Action::class, 'action_user');
    }

    /**
     * Actions créées par cet utilisateur
     */
    public function actionsCreated()
    {
        return $this->hasMany(Action::class, 'creator_id');
    }

}
