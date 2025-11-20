<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BooksTableSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Всё ради игры.',
            'author' => 'Нора Сакавич',
            'description' => 'Первая книга трилогии о Ниле Джостене, талантливом игроке в экси, который попадает в команду "Лисы" и сталкивается с неоднозначными событиями.',
            'year' => 2013,
            'available_copies' => 4,
        ]);

        Book::create([
            'title' => 'Преступление и наказание',
            'author' => 'Фёдор Достоевский',
            'description' => 'Великий роман о бывшем студенте Родионе Раскольникове, совершившем убийство и переживающем глубокие нравственные терзания.',
            'year' => 1866,
            'available_copies' => 6,
        ]);
    }
}
