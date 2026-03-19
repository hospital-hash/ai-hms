<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentDesignation extends Model
{
    use HasFactory;

    protected $table = 'department_designations';

    protected $fillable = [
        'user_department_id',
        'designation_id',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(UserDepartment::class, 'user_department_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
}
