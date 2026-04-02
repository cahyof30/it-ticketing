<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrioritySeeder extends Seeder
{
    public function run(): void
    {
        $priorities = [
            ['name' => 'Low', 'level' => 1, 'response_time' => 1440],
            ['name' => 'Medium', 'level' => 2, 'response_time' => 480],
            ['name' => 'High', 'level' => 3, 'response_time' => 120],
            ['name' => 'Critical', 'level' => 4, 'response_time' => 30],
        ];

        foreach ($priorities as $priority) {
            \App\Models\Priority::create($priority);
        }
    }
}
