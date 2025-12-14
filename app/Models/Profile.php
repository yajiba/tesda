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
        'uli',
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
        'birth_postal',
        'street',
        'barangay',
        'region',
        'province',
        'city',
        'postal',
        'add_region',
        'add_province',
        'add_city',
        'add_barangay',
        'full_address',
        'guardian_name',
        'guardian_address',
        'educational_att',
        'last_school_att',
        'last_school_att_year',
        'highschool',
        'elementary',
        'elem_year_graduated',
        'high_year_graduated',
        'classifications',
        'submitted_documents',
        'other_class_desc',
        'other_doc_desc',
        'doc_tor_desc',
        'doc_note_desc',
        'remarks',
        'ip_ethnicity',

    ];
}
