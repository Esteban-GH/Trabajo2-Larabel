<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = ['title', 'artist', 'created_at_display'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_songs');
    }
}