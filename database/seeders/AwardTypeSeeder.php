<?php

namespace Database\Seeders;

use App\Models\AwardType;
use Illuminate\Database\Seeder;

class AwardTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'award_name' => 'Merit Based',
                'status' => 'active',
            ],
            [
                'award_name' => 'Need-Based',
                'status' => 'active',
            ],
        ];

        foreach ($datas as $data) {
            AwardType::updateOrCreate(
                ['award_name' => $data['award_name']], // condition
                ['status' => $data['status']] // values to update/create
            );
        }
    }
}
