<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Department;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();

        foreach ($departments as $department) {
            Task::create([
                'title' => "Tâche principale - {$department->name}",
                'description' => "Description automatique pour {$department->name}",
                'status' => 'pending',
                'priority' => 'medium',
                'department_id' => $department->id,
                'assigned_to' => 1, // admin par défaut
                'due_date' => now()->addDays(7),
            ]);
        }
    }
}
