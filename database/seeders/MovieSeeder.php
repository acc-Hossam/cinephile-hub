<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run()
    {
        $movies = [
            [
                'title' => 'The Shawshank Redemption',
                'director' => 'Frank Darabont',
                'release_year' => 1994,
                'rating' => 9.3
            ],
            [
                'title' => 'The Godfather',
                'director' => 'Francis Ford Coppola',
                'release_year' => 1972,
                'rating' => 9.2
            ],
            [
                'title' => 'Pulp Fiction',
                'director' => 'Quentin Tarantino',
                'release_year' => 1994,
                'rating' => 8.9
            ],
            [
                'title' => 'The Dark Knight',
                'director' => 'Christopher Nolan',
                'release_year' => 2008,
                'rating' => 9.0
            ],
            [
                'title' => 'Forrest Gump',
                'director' => 'Robert Zemeckis',
                'release_year' => 1994,
                'rating' => 8.8
            ],
            [
                'title' => 'Inception',
                'director' => 'Christopher Nolan',
                'release_year' => 2010,
                'rating' => 8.8
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}