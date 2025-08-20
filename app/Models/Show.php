<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;
use App\Models\Booking;
class Show extends Model
{
    use HasFactory;
    protected $table = 'shows';
    protected $primaryKey = 'Show_Id';
    protected $fillable = ['Show_Movie', 'Box_Price', 'Platinum_Price', 'Gold_Price', 'Show_City', 'Show_location', 'Show_Date', 'Show_Time'];

    public function ticket()
    {
        return $this->hasOne(Ticket::class, 'show_id', 'Show_Id');
    }

    public function show()
    {
        return $this->hasMany(Booking::class, 'show_id', 'Show_Id');
    }
}
