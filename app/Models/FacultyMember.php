<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyMember extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_initial',
        'rank',
        'status',
        'color',
        'availability',
        'image',
        'educ_qualification',
        'years_in_service',
        'eligibility',
    ];
}
