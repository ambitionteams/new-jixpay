<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InstallCatalog extends Command
{
    protected $signature = 'jixpay:install-plans';
    protected $description = 'Install the launch catalog once, preserving all existing prices and packages';

    public function handle(): int
    {
        DB::transaction(function () {
            foreach (config('offers') as $slug => $offer) {
                $marker = 'catalog_installed_'.$slug;
                if (!DB::table('settings')->insertOrIgnore(['name' => $marker, 'value' => '1'])) {
                    continue;
                }
                if (DB::table('plans')->where('name', $offer['name'])->exists()) {
                    continue;
                }
                DB::table('plans')->insert([
                    'name' => $offer['name'], 'period' => $offer['period'],
                    'description' => $offer['summary'].' '.implode('. ', $offer['scope']).'.',
                    'USD' => $offer['USD'], 'INR' => $offer['INR'], 'EUR' => $offer['EUR'],
                ]);
            }
        });
        $this->info('Launch catalog installed. Manage packages and prices in Administration.');
        return self::SUCCESS;
    }
}
