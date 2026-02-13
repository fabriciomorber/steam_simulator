<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    protected $table = "games"; 

    public $timestamps = true;
    
    protected $fillable = [
        'title',
        'image',
        'release_date',
        'genre',
        'price',
        'description',
        'developer_id',
        'publisher_id'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    public function developer()
    {
        return $this->hasMany(Developer::class);
    }

    public function publisher()
    {
        return $this->hasMany(Publisher::class);
    }
}
