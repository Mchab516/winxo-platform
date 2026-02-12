<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'director_id',
    ];

    public function director()
    {
        return $this->belongsTo(User::class, 'director_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function actions()
    {
        return $this->hasMany(Action::class);
    }
}
