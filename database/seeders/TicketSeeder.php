<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $user = \App\Models\User::where('email', 'user@mail.com')->first();
        $it = \App\Models\User::where('email', 'it@mail.com')->first();

        $statusOpen = \App\Models\TicketStatus::where('name', 'Open')->first();
        $priority = \App\Models\Priority::where('name', 'High')->first();
        $dept = \App\Models\Department::first();

        for ($i = 1; $i <= 10; $i++) {
            $ticket = \App\Models\Ticket::create([
                'ticket_code' => 'TCK-' . now()->format('Ymd') . '-' . Str::random(6),
                'user_id' => $user->id,
                'department_id' => $dept->id,
                'priority_id' => $priority->id,
                'status_id' => $statusOpen->id,
                'assigned_to' => $it->id,
                'title' => "Issue ke-$i",
                'description' => "Deskripsi masalah ke-$i",
                'due_date' => now()->addDays(2),
            ]);

            // Comment
            \App\Models\TicketComment::create([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => 'Tolong segera diperbaiki',
            ]);

            // Activity
            \App\Models\TicketActivity::create([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'action' => 'created',
                'description' => ['message' => 'Ticket dibuat'],
            ]);
        }
    }
}
