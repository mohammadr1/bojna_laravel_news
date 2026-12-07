<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NeighborhoodNewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
        {
            Category::firstOrCreate(
                ['slug' => 'neighborhood-news'],
                [
                    'title' => 'اخبار محلات',
                    'description' => 'آخرین اخبار و رویدادهای محلات',
                    'status' => 1,
                    'meta_title' => 'اخبار محلات',
                    'meta_keywords' => 'اخبار محلات، اخبار محلی',
                    'meta_description' => 'آخرین اخبار، رویدادها و گزارش‌های محلات',
                ]
            );
        }
}
