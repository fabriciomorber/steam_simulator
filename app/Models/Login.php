<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Login extends Model
{
    use HasFactory;

    protected $table = "login"; 

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'password'
    ];

    public function user()
    {
        return $this->belongsToMany(User::class);
    }
}
