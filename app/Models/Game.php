<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'developer',
        'release_date',
        'platform_id',
        'genre',
    ];

    public function platform()
    {
        return $this->belongsTo(Platform::class)->withDefault([
            'name' => 'N/A'
        ]);
    }
    
}
