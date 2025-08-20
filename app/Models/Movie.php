<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Movie extends Model
{
    use HasFactory;
    protected $table = 'Movie';
    protected $primaryKey = 'Movie_id';
    protected $fillable = ['Movie_Name', 'Movie_Category', 'Movie_Language', 'Movie_Date', 'Movie_Description', 'Movie_Trailer', 'Movie_link', 'Movie_Image'];

}
