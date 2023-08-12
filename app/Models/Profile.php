<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;
    protected $table = 'user_profile';
    protected $fillable = [
        'user_id',
        'mobile',
        'tel',
        'gender',
        'civil_status',
        'nationality',
        'photo',
        'birthdate',
        'birth_region',
        'birth_province',
        'birth_city',
        'street',
        'barangay',
        'district',
        'region',
        'province',
        'city',
        'guardian_name',
        'guardian_address',
        'educational_att',

    ];
}
