<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        // for ($i = 0; $i < 20; $i++) {
        //     News::create([
        //         'title' => Str::random(10),
        //         'sub_text' => Str::random(30),
        //         'body' => Str::random(150),
        //         'photo' => "news/JlQK1gl4PnkmfaUMdzdbpiP1B0R5FpAUoNBrF319.jpg",
        //     ]);
        // }

        for ($i = 0; $i < 10; $i++) {
            Comment::create([
                'user_id' => 3,
                'news_id' => 100,
                'comment' => Str::random(20),
            ]);
        }
    }
}