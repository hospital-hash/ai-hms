<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{
    Member
};

class Member_detail extends Model
{
    use HasFactory;
    // Define the relationship to the Member
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
    }
}
