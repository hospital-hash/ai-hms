<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class UserDepartment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_type_id', 'name', 'status', 'deleted_by'];

    public function userType()
    {
        return $this->belongsTo(UserType::class);
    }

    public function designations()
    {
        return $this->belongsToMany(
        Designation::class,
        'department_designations',  // correct table name
        'user_department_id',
        'designation_id'
    )->withTimestamps();
    }

}
