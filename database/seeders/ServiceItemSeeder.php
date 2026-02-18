<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ServiceItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('service_items')->insert([
            [
                'service_id' => 1,
                'title'      => 'Custom Website Design',
                'image'      => 'uploads/service-items/design.png',
                'is_active'  => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'service_id' => 1,
                'title'      => 'Responsive Layout',
                'image'      => 'uploads/service-items/responsive.png',
                'is_active'  => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'service_id' => 2,
                'title'      => 'Laravel REST API',
                'image'      => 'uploads/service-items/api.png',
                'is_active'  => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'service_id' => 2,
                'title'      => 'Admin Panel Development',
                'image'      => 'uploads/service-items/admin.png',
                'is_active'  => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
        ]);
    }
}
