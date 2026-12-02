<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user1 = User::create([
            'name' => 'Mohamed',
            'email' => 'mohamed@laravel.com',
            'password' => Hash::make('asdasdasd')
        ]);

        $user2 = User::create([
            'name' => 'Zain',
            'email' => 'zain@laravel.com',
            'password' => Hash::make('asdasdasd')
        ]);

        Post::create([
            'user_id' => $user1->id,
            'content' => 'I have been working at laravel for 5 years now. WOW!',
        ]);

        Post::create([
            'user_id' => $user2->id,
            'content' => 'I am starting to learn Laravel. I like it!',
        ]);
    }
}
