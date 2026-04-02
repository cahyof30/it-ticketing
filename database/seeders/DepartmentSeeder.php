<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'IT', 'description' => 'Teknologi & Infrastruktur'],
            ['name' => 'HR', 'description' => 'Human Resource'],
            ['name' => 'FAT', 'description' => 'Finance, Accounting & Tax'],
            ['name' => 'Produksi', 'description' => 'Produksi'],
            ['name' => 'Sales', 'description' => 'Pemasaran'],
        ];

        foreach ($departments as $dept) {
            \App\Models\Department::create($dept);
        }
    }
}
