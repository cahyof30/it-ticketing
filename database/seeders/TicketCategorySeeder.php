<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TicketCategory;
use App\Models\Priority;

class TicketCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Ambil priority (pastikan sudah ada)
        $low = Priority::where('name', 'Low')->first()?->id ?? 1;
        $medium = Priority::where('name', 'Medium')->first()?->id ?? 2;
        $high = Priority::where('name', 'High')->first()?->id ?? 3;
        $critical = Priority::where('name', 'Critical')->first()?->id ?? 4;

        TicketCategory::insert([
            [
                'name' => 'Hardware Issue',
                'description' => 'Masalah pada perangkat keras seperti PC, laptop, printer',
                'priority_id' => $high,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Software Issue',
                'description' => 'Aplikasi error, crash, atau tidak berjalan',
                'priority_id' => $medium,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Network Problem',
                'description' => 'Internet lambat, tidak konek, atau LAN bermasalah',
                'priority_id' => $high,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Email Issue',
                'description' => 'Masalah email tidak terkirim / tidak masuk',
                'priority_id' => $medium,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Access Request',
                'description' => 'Permintaan akses sistem atau aplikasi',
                'priority_id' => $low,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Password Reset',
                'description' => 'Reset password akun user',
                'priority_id' => $low,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Server Issue',
                'description' => 'Server down atau error',
                'priority_id' => $high,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Database Issue',
                'description' => 'Masalah database error atau tidak bisa diakses',
                'priority_id' => $high,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Security Issue',
                'description' => 'Masalah keamanan seperti virus atau hacking',
                'priority_id' => $critical,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Other',
                'description' => 'Permasalahan lain yang tidak termasuk kategori',
                'priority_id' => $low,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}