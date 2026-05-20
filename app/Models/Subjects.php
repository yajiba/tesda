<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Subjects extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'subjects';
    protected $fillable = [
        'subj_code',
        'subj_description',
        'lec_units',
        'lab_units',
        'units',
        'credit',
        'custom_prerequisite',
        'subj_status',
    ];

    public function prerequisites()
    {
        return $this->belongsToMany(Subjects::class, 'subject_prerequisites', 'subject_id', 'prerequisite_subject_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [

    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [

    ];


}
