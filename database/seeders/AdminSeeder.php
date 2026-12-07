<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (Admin::where('email', config('admin.email'))->exists()) {
            return;
        }
        if (! config('admin.password')) {
            throw new RuntimeException('Укажите ADMIN_PASSWORD в .env перед запуском сидов.');
        }
        Admin::factory()->create(['name' => config('admin.name'), 'email' => config('admin.email'), 'password' => config('admin.password')]);
    }
}
