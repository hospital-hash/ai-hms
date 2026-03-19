<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Designation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'status'];

    protected $dates = ['deleted_at'];
    public function departments()
    {
         return $this->belongsToMany(
        UserDepartment::class,
        'department_designations',  // correct table name
        'designation_id',
        'user_department_id'
    )->withTimestamps();
    }
}
