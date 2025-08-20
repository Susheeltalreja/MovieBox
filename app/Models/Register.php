<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    use HasFactory;
    protected $table = 'register';
    protected $primaryKey = 'User_Id';
    protected $fillable = ['User_Name', 'User_Email', 'User_Password'];
}
