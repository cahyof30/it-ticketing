<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Open', 'is_closed' => false],
            ['name' => 'In Progress', 'is_closed' => false],
            ['name' => 'Pending', 'is_closed' => false],
            ['name' => 'Resolved', 'is_closed' => false],
            ['name' => 'Closed', 'is_closed' => true],
        ];

        foreach ($statuses as $status) {
            \App\Models\TicketStatus::create($status);
        }
    }
}
