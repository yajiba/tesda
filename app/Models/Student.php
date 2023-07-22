<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'fname',
        'lname',
        'mname',
        'email',
        'email_verified_at',
        'password',
        'address',
        'contact_no',
        'photo',
        'gender',
        'birthdate',
        'status',
    ];

    
}
