<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'roll_number',
        'name',
        'email',
        'phone',
        'department',
        'semester',
        'gpa',
        'address',
        'admission_date',
        'status',
    ];
}
