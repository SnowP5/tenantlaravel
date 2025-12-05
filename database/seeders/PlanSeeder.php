<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'price' => '100000',
                'stripe_plan_id' => 'prod_TVwliZtC1405Gv',
                'stripe_price_id' => 'price_1SYurw7GtpP0jPRSrXtND9X6',
            ]
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
