<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $table = 'reviews';
    protected $fillable = ['user_id', 'show_movie', 'comment', 'rating'];
    public function user()
    {
        return $this->belongsTo(Register::class, 'user_id', 'User_Id');
    }
}
