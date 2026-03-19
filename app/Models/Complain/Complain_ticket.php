<?php

namespace App\Models\Complain;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class Complain_ticket extends Model
{
    use HasFactory;

    // function userDetails()
    // {
    //     return $this->hasMany(User::class);
    // }

    function complainTicketResponse()
    {
        return $this->hasMany(Complain_ticket_response::class);
    }
}
