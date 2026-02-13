<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Developer extends Model
{
    use HasFactory;

    protected $table = "developers"; 

    public $timestamps = true;
    
    protected $fillable = [
        'name'
    ];
}
