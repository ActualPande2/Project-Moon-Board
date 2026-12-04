<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $tags = [
            'Meme',
            'Artwork',
            'Fanmade Content',
            'Guide/Tips',
            'General Discussion',
            'Game Content',
            'Leviathan/Distortion Detective',
            'Theory',
            'Question',
            'Lore',
        ];

        foreach ($tags as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }
    }
}
