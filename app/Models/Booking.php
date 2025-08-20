<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Show;
class Booking extends Model
{
    use HasFactory;
    protected $table = 'booking';
    protected $primaryKey = 'booking_id';
    protected $fillable = ['show_id', 'Name', 'Email', 'Ticket_Type', 'Total_Buy'];

    public function show()
    {
        return $this->belongsTo(Show::class, 'show_id', 'Show_Id');
    }
}
