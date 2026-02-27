<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Listing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test users
        $users = User::factory(5)->create([
            'bio' => 'I love sharing and learning new skills!',
        ]);

        // Create listings for each user
        $users->each(function (User $user) {
            Listing::factory(3)->create([
                'user_id' => $user->id,
            ]);
        });

        // Create a demo user without factory
        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'bio' => 'Passionate about skill exchange and community learning.',
        ])->listings()->createMany([
            [
                'category' => 'programming',
                'title' => 'Learn Laravel in Exchange for French Lessons',
                'description' => 'I\'m an experienced PHP/Laravel developer with 5+ years in web development. I can teach you Laravel from basics to advanced topics. In exchange, I\'m interested in learning French conversation skills.',
                'offered_skill' => 'Laravel & PHP Development',
                'wanted_skill' => 'French Language Lessons',
                'status' => 'active',
            ],
            [
                'category' => 'design',
                'title' => 'Graphic Design Help Needed - Offering Web Development',
                'description' => 'I need someone to help create modern, professional graphics for my startup. I can offer web development services or front-end development in return.',
                'offered_skill' => 'Full Stack Web Development',
                'wanted_skill' => 'Graphic Design & Branding',
                'status' => 'active',
            ],
            [
                'category' => 'fitness',
                'title' => 'Personal Training for Cooking Classes',
                'description' => 'I\'m a certified fitness trainer offering personalized training sessions. Looking for someone to teach me cooking and meal preparation skills.',
                'offered_skill' => 'Fitness Training',
                'wanted_skill' => 'Cooking & Nutrition',
                'status' => 'active',
            ],
        ]);
    }
}

