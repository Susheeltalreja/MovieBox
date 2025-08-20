<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Show;
class Ticket extends Model
{
    use HasFactory;
    protected $table = 'table';
    protected $primaryKey = 'Ticket_id';
    protected $fillable = ['Total_Ticket', 'Box_Ticket', 'Platinum_Ticket', 'Gold_Ticket', 'show_id'];

    public function set()
    {
        return $this->BelongsTo(Show::class, 'show_id', 'Show_Id');
    }
}
//						
