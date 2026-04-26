<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Song;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $songs = [
            ['title' => 'Bliss',                  'artist' => 'Muse',        'created_at_display' => '2001-09-17'],
            ['title' => 'Bohemian Rhapsody',       'artist' => 'Queen',       'created_at_display' => '1975-10-31'],
            ['title' => 'Smells Like Teen Spirit', 'artist' => 'Nirvana',     'created_at_display' => '1991-09-10'],
            ['title' => 'Losing My Religion',      'artist' => 'R.E.M.',      'created_at_display' => '1991-03-12'],
            ['title' => 'Black Hole Sun',          'artist' => 'Soundgarden', 'created_at_display' => '1994-06-21'],
            ['title' => 'Wonderwall',              'artist' => 'Oasis',       'created_at_display' => '1995-10-30'],
            ['title' => 'Under the Bridge',        'artist' => 'RHCP',        'created_at_display' => '1992-03-09'],
            ['title' => 'No Surprises',            'artist' => 'Radiohead',   'created_at_display' => '1997-01-01'],
            ['title' => 'Come As You Are',         'artist' => 'Nirvana',     'created_at_display' => '1992-03-02'],
            ['title' => 'The Scientist',           'artist' => 'Coldplay',    'created_at_display' => '2002-11-04'],
        ];

        foreach ($songs as $song) {
            Song::create($song);
        }
    }
}