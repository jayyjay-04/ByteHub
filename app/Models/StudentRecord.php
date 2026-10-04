<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_number',
        'first_name',
        'middle_name',
        'last_name',
        'mobile_number',
        'year_level',
        'section',

        'guardian_name',
        'relationship',
        'guardian_contact_number',
        'province',
        'city',
        'barangay',
        'street_address',
    ];
}
