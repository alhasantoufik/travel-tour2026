<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'service_title' => 'Web Development',
                'description'   => 'We provide modern and responsive web development services.',
                'image'         => 'uploads/services/web-development.png',
                'is_active'     => 1,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'service_title' => 'Laravel Development',
                'description'   => 'Custom Laravel application development with best practices.',
                'image'         => 'uploads/services/laravel.png',
                'is_active'     => 1,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'service_title' => 'UI/UX Design',
                'description'   => 'Clean and user-friendly UI/UX design solutions.',
                'image'         => 'uploads/services/ui-ux.png',
                'is_active'     => 1,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
        ]);
    }
}
