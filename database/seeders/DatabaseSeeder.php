<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        JobListing::create([
            'title' => 'Senior Software Developer',
            'tags' => 'laravel, Javascript',
            'company' => 'TeknoKent',
            'location' => 'Ankara,Turkey',
            'email' => 'teknokent@metu.edu.tr',
            'website' => 'https://odtuteknokent.com.tr/en/',
            'description' => 'The applicant must have 6 years experience working with Laravel'
        ]);

        JobListing::create([
            'title' => 'Python Developer',
            'tags' => 'Python, Django',
            'company' => 'TeknoKent',
            'location' => 'Ankara,Turkey',
            'email' => 'teknokent@metu.edu.tr',
            'website' => 'https://odtuteknokent.com.tr/en/',
            'description' => 'The engineer will be responsibe to developing and deploying projects with Django.'
        ]);
    }
}
