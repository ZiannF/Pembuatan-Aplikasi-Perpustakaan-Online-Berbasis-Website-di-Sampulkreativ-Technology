<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Admin::updateOrCreate(
            ['username' => 'zian'],
            [
                'name' => 'Zian',
                'password' => \Illuminate\Support\Facades\Hash::make('1111'),
            ]
        );
    }
}
