<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }
        foreach ([
            ['Web development review', 'Review site structure and prepare a prioritized engineering brief.', 'one-time', 15000, 1200000, 14000],
            ['SEO maintenance', 'Review indexing, page metadata and monthly search performance.', 'monthly', 10000, 800000, 9000],
            ['Software maintenance', 'Maintain an agreed application scope over a twelve-month service term.', 'annual', 120000, 9600000, 110000],
        ] as [$name,$description,$period,$usd,$inr,$eur]) {
            DB::table('plans')->updateOrInsert(['name' => $name], ['description' => $description, 'period' => $period, 'USD' => $usd, 'INR' => $inr, 'EUR' => $eur]);
        }
    }
}
