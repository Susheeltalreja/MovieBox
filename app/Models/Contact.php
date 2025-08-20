<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact_us';
    protected $primaryKey = 'Contact_id';
    protected $fillble = ['user_id', 'name', 'user_email', 'user_subject', 'user_message'];
}
