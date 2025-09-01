<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = collect([
            [
                'title' => 'book one',
                'price' => '3500',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'book two',
                'price' => '4000',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ' book three',
                'price' => '5000',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ]);

            $books->each(function($book){
                Book::insert($book);
            });
    }
}
