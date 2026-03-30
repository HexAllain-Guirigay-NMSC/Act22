<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $table = 'users'; // explicitly set table

    protected $primaryKey = 'user_id'; // FIXED

    public $timestamps = false; // IMPORTANT (your table has no timestamps)

    protected $fillable = [
        'username',
        'password',
        'fullname',
        'token'
    ];
}