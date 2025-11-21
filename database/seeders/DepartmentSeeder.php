<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            "Informatique",
            "Marketing",
            "Finance",
            "Ressources Humaines",
            "Direction Générale",
            "Supply Chain",
            "Audit & Contrôle",
            "Sécurité & HSE",
        ];

        foreach ($departments as $dep) {
            Department::create([
                'name' => $dep,
            ]);
        }
    }
}
